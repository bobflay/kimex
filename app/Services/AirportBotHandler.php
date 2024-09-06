<?php
namespace App\Services;

use Illuminate\Support\Facades\Log;

class AirportBotHandler implements BotHandlerInterface
{
    protected $openAi;
    protected $airportData;
    protected $botService;

    public function __construct(OpenAi $openAi, AirportData $airportData, BotService $botService)
    {
        $this->openAi = $openAi;
        $this->airportData = $airportData;
        $this->botService = $botService;
    }

    public function handleConversation($value, $phoneNumberId)
    {
        $contacts = $value['contacts'][0] ?? [];
        $messages = $value['messages'][0] ?? [];

        $wa_id = $contacts['wa_id'] ?? 'Unknown';
        $name = $contacts['profile']['name'] ?? 'Unknown';
        $message_text = $messages['text']['body'] ?? 'No message';

        Log::info("AirportBot WhatsApp Message Received:", ['wa_id' => $wa_id, 'message' => $message_text]);

        $data = $this->airportData->getData();
        $ai_response = $this->openAi->getResponse($message_text, $data);
        $accessToken = env('WhatsappToken');
        // Send reply (using a shared method or service to send the reply)
        $this->botService->sendReply($wa_id, $ai_response, $accessToken, $phoneNumberId);
    }
}