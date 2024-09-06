<?php
namespace App\Services;

class BotFactory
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

    public function getBotHandler($phoneNumberId)
    {
        switch ($phoneNumberId) {
            case '401755166354530':
                return new AirportBotHandler($this->openAi, $this->airportData, $this->botService);
            case '458131194039439':
                return new RestaurantBotHandler($this->openAi,$this->botService);
            default:
                throw new \Exception("No bot handler found for phone number ID: $phoneNumberId");
        }
    }
}