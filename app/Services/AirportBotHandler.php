<?php
namespace App\Services;

use Illuminate\Support\Facades\Log;
use App\Models\Bot;
use App\Services\RefugeeBotHandler;

class AirportBotHandler extends BaseBotHandler implements BotHandlerInterface
{
    protected $openAi;
    protected $airportData;
    protected $botService;
    protected $chatService;
    protected $refugeeBotHandler;

    public function __construct(OpenAi $openAi, AirportData $airportData, BotService $botService, ChatService $chatService)
    {
        $this->openAi = $openAi;
        $this->airportData = $airportData;
        $this->botService = $botService;
        $this->chatService = $chatService;
        $this->restaurantData = new RestaurantData();
        $this->refugeeBotHandler = new refugeeBotHandler($this->openAi, $this->restaurantData, $this->botService, $this->chatService);



    }

    public function handleConversation($value, $phoneNumberId)
    {
        $contacts = $value['contacts'][0] ?? [];
        $messages = $value['messages'][0] ?? [];

        $wa_id = $contacts['wa_id'] ?? 'Unknown';
        $name = $contacts['profile']['name'] ?? 'Unknown';
        $message_text = $messages['text']['body'] ?? 'No message';

        if($wa_id=='96181720138')
        {
            return $this->refugeeBotHandler->handleConversation($value,$phoneNumberId);
        }


        if($message_text != 'No message')
        {
            Log::info("AirportBot WhatsApp Message Received:", ['wa_id' => $wa_id, 'message' => $message_text]);

            $data = $this->airportData->getData();
            $bot = Bot::find(1);
    
            // Generate the specific prompt for the airport bot
            $prompt = "You are a traveler assistant developed by Ibrahim Fleifel in Xpertbot Academy to help users asking about their flight details at Beirut Airport. The following information is available for the flight:
                Generate a response that provides the traveler with all relevant details about their flight.
                Respond only when necessary and avoid sending flight details if the user simply greets or thanks you.
                User question: $message_text, and airport data: " . json_encode($data);
    
            $ai_response = $this->openAi->getResponse($prompt,$bot);
            $bot = Bot::where('phone_number_id',$phoneNumberId)->get()->first();
            $accessToken = $bot->access_token;
            // Send reply (using a shared method or service to send the reply)
            $this->botService->sendReply($wa_id, $ai_response, $accessToken, $phoneNumberId);
    
            $this->chatService->logChat($phoneNumberId,$wa_id, $name, $message_text, $ai_response,'text',null);
        }

    }
}