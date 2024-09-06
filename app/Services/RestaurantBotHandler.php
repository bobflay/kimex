<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class RestaurantBotHandler implements BotHandlerInterface
{

    protected $openAi;
    protected $botService;

    public function __construct(OpenAi $openAi, BotService $botService)
    {
        $this->openAi = $openAi;
        $this->botService = $botService;
    }

    public function handleConversation($value, $phoneNumberId)
    {
        $contacts = $value['contacts'][0] ?? [];
        $messages = $value['messages'][0] ?? [];

        $wa_id = $contacts['wa_id'] ?? 'Unknown';
        $name = $contacts['profile']['name'] ?? 'Unknown';
        $message_text = $messages['text']['body'] ?? 'No message';

        Log::info("RestaurantBot WhatsApp Message Received:", ['wa_id' => $wa_id, 'message' => $message_text]);

        // Use AI response or predefined response
        $ai_response = "Thank you for reaching out to the restaurant.";
        $accessToken = env('RestaurantToken');
        // Send reply (using a shared method or service to send the reply)
        $this->botService->sendReply($wa_id, $ai_response, $accessToken, $phoneNumberId);

    }
}