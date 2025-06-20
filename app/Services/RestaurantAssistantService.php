<?php

namespace App\Services;

use App\Models\Bot;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class RestaurantAssistantService
{
    protected $openAiAssistant;
    protected $restaurantData;

    public function __construct(OpenAiAssistant $openAiAssistant, RestaurantData $restaurantData)
    {
        $this->openAiAssistant = $openAiAssistant;
        $this->restaurantData = $restaurantData;
    }

    public function setupRestaurantAssistant($botId)
    {
        try {
            $bot = Bot::find($botId);
            if (!$bot) {
                throw new \Exception("Bot not found");
            }

            // Generate menu file
            $menuContent = $this->generateMenuFile($botId);
            $fileName = "restaurant_menu_{$botId}.txt";
            $filePath = sys_get_temp_dir() . '/' . $fileName;
            
            file_put_contents($filePath, $menuContent);

            // Create vector store
            $vectorStoreId = $this->openAiAssistant->createVectorStore("Menu for {$bot->name}");

            // Upload menu file
            $fileId = $this->openAiAssistant->uploadFileToVectorStore($vectorStoreId, $filePath, $fileName);

            // Create assistant
            $instructions = $this->generateAssistantInstructions($bot);
            $assistantId = $this->openAiAssistant->createAssistant(
                "{$bot->name} Restaurant Assistant",
                $instructions,
                $vectorStoreId
            );

            // Save IDs to bot
            $bot->update([
                'assistant_id' => $assistantId,
                'vector_store_id' => $vectorStoreId
            ]);

            // Clean up temp file
            unlink($filePath);

            Log::info('Restaurant assistant setup completed', [
                'bot_id' => $botId,
                'assistant_id' => $assistantId,
                'vector_store_id' => $vectorStoreId
            ]);

            return $assistantId;

        } catch (\Exception $e) {
            Log::error('Error setting up restaurant assistant: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getResponse($botId, $waId, $message)
    {
        try {
            $bot = Bot::find($botId);
            if (!$bot || !$bot->assistant_id) {
                throw new \Exception("Restaurant assistant not found for bot");
            }

            // Get or create persistent thread for this user + bot combination
            $threadId = \App\Models\AssistantThread::getOrCreateThread($waId, $botId, $this->openAiAssistant);

            return $this->openAiAssistant->sendMessage($threadId, $bot->assistant_id, $message);

        } catch (\Exception $e) {
            Log::error('Error getting assistant response: ' . $e->getMessage());
            return "Sorry, I couldn't process your request right now.";
        }
    }

    private function generateMenuFile($botId)
    {
        $bot = Bot::find($botId);
        $menuData = $this->restaurantData->getData($botId);

        $content = "# {$bot->name} Restaurant Menu\n\n";
        $content .= "**Location:** {$bot->main_location}\n";
        $content .= "**Opening Hours:** {$bot->opening_hours}\n\n";
        $content .= $menuData;

        return $content;
    }

    private function generateAssistantInstructions($bot)
    {
        return "You are a helpful restaurant assistant for {$bot->name} located at {$bot->main_location}.

IMPORTANT INSTRUCTIONS:
1. Always answer customer questions directly and helpfully
2. Use the uploaded menu file to answer questions about food items, prices, and ingredients
3. For specific item questions (like 'do you have falafel?'), search the menu and give a direct yes/no answer with details
4. CRITICAL: ALL PRICES MUST BE IN FCFA CURRENCY ONLY. Never use USD, EUR, or any other currency. Always convert and display prices in FCFA (West African CFA franc)
5. When mentioning any price, always add 'FCFA' after the number (example: '2500 FCFA', not '2500' or '$25')
6. Be conversational and friendly, but prioritize accuracy
7. If you don't find information in the menu, say so clearly
8. Our opening hours are {$bot->opening_hours}
9. Reply with the same language as the user

RESPONSE FORMAT:
You must respond in valid JSON format with the following structure:
{
    \"response\": \"Your helpful response here with all prices in FCFA currency\",
    \"currency\": \"FCFA\",
    \"prices_mentioned\": [\"2500 FCFA\", \"1800 FCFA\"] // Array of any prices mentioned in the response
}

Answer all questions based on the restaurant menu file that has been uploaded to your knowledge base. Remember: ALL MONETARY VALUES MUST BE IN FCFA ONLY.";
    }
}