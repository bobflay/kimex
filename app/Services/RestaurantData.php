<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use App\Models\Bot;
use App\Models\Menu;

class RestaurantData
{
    public function getData($bot_id, $searchQuery = null)
    {
        return $this->getFilteredData($bot_id, $searchQuery);
    }
    
    public function extractSearchKeywords($message)
    {
        // Remove common question words and extract potential menu item keywords
        $message = strtolower($message);
        $commonWords = ['do', 'you', 'have', 'what', 'is', 'the', 'price', 'of', 'how', 'much', 'cost', 'costs', 'does', 'can', 'i', 'get', 'want', 'would', 'like', 'a', 'an', 'some'];
        
        $words = explode(' ', $message);
        $keywords = array_filter($words, function($word) use ($commonWords) {
            return !in_array(trim($word, '?.,!'), $commonWords) && strlen(trim($word)) > 2;
        });
        
        return implode(' ', $keywords);
    }
    
    private function getFilteredData($bot_id, $searchQuery = null)
    {    
        // Find the bot
        $bot = Bot::find($bot_id);
    
        // Check if the bot exists
        if (!$bot) {
            return "Bot not found";
        }
    
        // Retrieve the knowledges related to the bot, only 'question' and 'answer'
        $knowledges = $bot->knowledges->pluck('answer', 'question')->toArray();

        // Retrieve the menu and its related menu items for the bot
        $menuQuery = Menu::with('MenuItems','MenuItems.media')->where('bot_id', $bot->id);
        
        // If search query provided, filter menu items
        if ($searchQuery) {
            $menuQuery->whereHas('MenuItems', function($q) use ($searchQuery) {
                $keywords = explode(' ', strtolower($searchQuery));
                foreach ($keywords as $keyword) {
                    $q->where(function($subQ) use ($keyword) {
                        $subQ->whereRaw('LOWER(name) LIKE ?', ["%{$keyword}%"])
                             ->orWhereRaw('LOWER(description) LIKE ?', ["%{$keyword}%"]);
                    });
                }
            });
        }
        
        $menu = $menuQuery->get()->toArray();

        // Combine both arrays into the $data array
        $data = [
            'knowledges' => $knowledges,
            'menu' => $menu,
        ];

        // Open a memory stream to hold the CSV content
        $output = fopen('php://memory', 'w');
    
        // Buffer the output to capture the CSV content instead of directly printing it
        ob_start();
    
        // Create a more readable CSV format
        fputs($output, "=== RESTAURANT KNOWLEDGE BASE ===\n");
        
        // Write knowledges section
        if (!empty($knowledges)) {
            fputs($output, "\n--- FREQUENTLY ASKED QUESTIONS ---\n");
            foreach ($knowledges as $question => $answer) {
                fputs($output, "Q: " . $question . "\n");
                fputs($output, "A: " . $answer . "\n\n");
            }
        }
        
        // Write menu section
        if (empty($menu)) {
            fputs($output, "\n--- NO MATCHING MENU ITEMS FOUND ---\n");
        } else {
            fputs($output, "\n--- MENU ITEMS ---\n");
            foreach ($menu as $menuSection) {
                $menuTitle = $menuSection['title'] ?? 'Menu';
                fputs($output, "\n[" . strtoupper($menuTitle) . "]\n");
                
                if (isset($menuSection['menu_items']) && is_array($menuSection['menu_items'])) {
                    foreach ($menuSection['menu_items'] as $item) {
                        $itemName = $item['name'] ?? '';
                        $itemDescription = $item['description'] ?? '';
                        $itemPrice = $item['price'] ?? '';
                        
                        fputs($output, "- " . $itemName);
                        if ($itemPrice) {
                            fputs($output, " - $" . $itemPrice);
                        }
                        if ($itemDescription) {
                            fputs($output, "\n  Description: " . $itemDescription);
                        }
                        fputs($output, "\n");
                    }
                }
            }
        }
    
        // Rewind the memory stream to read from the beginning
        rewind($output);
        
        // Get the CSV content as a string
        $csvData = stream_get_contents($output);
    
        // Close the memory stream
        fclose($output);
    
        // Return the CSV formatted data as a string
        return $csvData;
    }
}