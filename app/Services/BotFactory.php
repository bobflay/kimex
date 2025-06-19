<?php
namespace App\Services;
use Log;


class BotFactory
{
    protected $openAi;
    protected $airportData;
    protected $restaurantData;
    protected $chatService;
    protected $botService;
    
    public function __construct(
        OpenAi $openAi, 
        AirportData $airportData, 
        RestaurantData $restaurantData, 
        BotService $botService,
        ChatService $chatService
    )

    {
        $this->openAi = $openAi;
        $this->airportData = $airportData;
        $this->restaurantData = $restaurantData;
        $this->botService = $botService;
        $this->chatService = $chatService;
        

    }

    public function getBotHandler($phoneNumberId)
    {
        // switch ($phoneNumberId) {
        //     // case '401755166354530':
        //     //     Log::info("Using AirportBotHandler for phone_number_id: $phoneNumberId");
        //     //     return new AirportBotHandler($this->openAi, $this->airportData, $this->botService, $this->chatService);
                
        //     default:

            return new RestaurantBotHandler($this->openAi, $this->restaurantData, $this->botService, $this->chatService);

        // }
    }
}