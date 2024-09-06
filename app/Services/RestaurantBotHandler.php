<?php

namespace App\Services;
use Log;


class RestaurantBotHandler implements BotHandlerInterface
{
    protected $openAi;
    protected $botService;
    protected $chatService;
    protected $restaurantData;

    public function __construct(OpenAi $openAi, RestaurantData $restaurantData, BotService $botService, ChatService $chatService)
    {
        $this->openAi = $openAi;
        $this->botService = $botService;
        $this->restaurantData = $restaurantData;
        $this->chatService = $chatService;
    }

    public function handleConversation($value, $phoneNumberId)
    {
        $contacts = $value['contacts'][0] ?? [];
        $messages = $value['messages'][0] ?? [];

        $wa_id = $contacts['wa_id'] ?? 'Unknown';
        $name = $contacts['profile']['name'] ?? 'Unknown';
        $message_text = $messages['text']['body'] ?? 'No message';

        $menuData = $this->getMenuData();  // Assume a method to get menu or restaurant data

        // Generate the specific prompt for the restaurant bot
        $prompt = "You are a restaurant assistant developed by Ibrahim Fleifel in Xpertbot Academy to help users with inquiries related to a restaurant. You can provide information about the menu, daily specials, opening hours, and any reservation details.
                    Respond only with relevant restaurant information.
                    User question: $message_text, and restaurant data: " . json_encode($menuData);

        Log::info('restaurant prompt');
        Log::info($prompt);

        // Use the OpenAi class to get the response based on the generated prompt
        $ai_response = $this->openAi->getResponse($prompt);
        $accessToken = env('RestaurantToken');
        $this->botService->sendReply($wa_id, $ai_response, $accessToken, $phoneNumberId);
        
        $this->chatService->logChat($wa_id, $name, $message_text, $ai_response);


    }

    private function getMenuData()
    {
        // Logic to retrieve menu or restaurant-related data
        return $this->restaurantData->getData();
    }
}