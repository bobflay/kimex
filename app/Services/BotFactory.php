<?php
namespace App\Services;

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
        switch ($phoneNumberId) {
            case '401755166354530':
                return new AirportBotHandler($this->openAi, $this->airportData, $this->botService, $this->chatService);
            case '458131194039439':
                return new RestaurantBotHandler($this->openAi, $this->restaurantData, $this->botService, $this->chatService);
            default:
                throw new \Exception("No bot handler found for phone number ID: $phoneNumberId");
        }
    }
}