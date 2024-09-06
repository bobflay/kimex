<?php
namespace App\Services;

use Illuminate\Support\Facades\Log;

class AirportBotHandler implements BotHandlerInterface
{
    protected $openAi;
    protected $airportData;

    public function __construct(OpenAi $openAi, AirportData $airportData)
    {
        $this->openAi = $openAi;
        $this->airportData = $airportData;
    }

    public function handleConversation($value, $accessToken, $phoneNumberId)
    {
        $contacts = $value['contacts'][0] ?? [];
        $messages = $value['messages'][0] ?? [];

        $wa_id = $contacts['wa_id'] ?? 'Unknown';
        $name = $contacts['profile']['name'] ?? 'Unknown';
        $message_text = $messages['text']['body'] ?? 'No message';

        Log::info("AirportBot WhatsApp Message Received:", ['wa_id' => $wa_id, 'message' => $message_text]);

        $data = $this->airportData->getData();
        $ai_response = $this->openAi->getResponse($message_text, $data);

        // Send reply (using a shared method or service to send the reply)
        app('BotService')->sendReply($wa_id, $ai_response, $accessToken, $phoneNumberId);
    }
}