<?php
namespace App\Services;

class BotFactory
{
    protected $openAi;
    protected $airportData;

    public function __construct(OpenAi $openAi, AirportData $airportData)
    {
        $this->openAi = $openAi;
        $this->airportData = $airportData;
    }

    public function getBotHandler($phoneNumberId)
    {
        switch ($phoneNumberId) {
            case '401755166354530':
                return new AirportBotHandler($this->openAi, $this->airportData);
            case '458131194039439':
                return new RestaurantBotHandler();
            default:
                throw new \Exception("No bot handler found for phone number ID: $phoneNumberId");
        }
    }
}