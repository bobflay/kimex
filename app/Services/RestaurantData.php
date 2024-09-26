<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use App\Models\Bot;
use App\Models\Menu;

class RestaurantData
{
    public function getData($bot_id)
    {    
        // Find the bot
        $bot = Bot::find($bot_id);
    
        // Check if the bot exists
        if (!$bot) {
            return "Bot not found";
        }
    
        // Retrieve the knowledges related to the bot, only 'question' and 'answer'
        $knowledges = $bot->knowledges->pluck('question', 'answer')->toArray();

        // Retrieve the menu and its related menu items for the bot
        $menu = Menu::with('MenuItems','MenuItems.media')->where('bot_id', $bot->id)->get()->toArray();

        // Combine both arrays into the $data array
        $data = [
            'knowledges' => $knowledges,
            'menu' => $menu,
        ];

        // Return the combined data as JSON
        return json_encode($data);
    
        // // Open a memory stream to hold the CSV content
        // $output = fopen('php://output', 'w');
    
        // // Buffer the output to capture the CSV content instead of directly printing it
        // ob_start();
    
        // // Add CSV headers
        // fputcsv($output, ['question', 'answer']);
    
        // // Write the knowledges into the CSV content
        // foreach ($knowledges as $question => $answer) {
        //     fputcsv($output, [$question, $answer]);
        // }
    
        // // Get the CSV content as a string
        // $csvData = ob_get_clean();
    
        // // Close the memory stream
        // fclose($output);
    
        // // Return the CSV formatted data as a string
        // return $csvData;
    }
}