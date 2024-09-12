<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class BaseBotHandler
{

    /**
     * Check if the message is a greeting (in multiple languages).
     */
    protected function isGreeting($message)
    {
        $greetings = [
            'hello', 'hi', 'hey', 'bonjour', 'salut', 'مرحبا', 'اهلا', 'hola', 'hallo', 'ciao'
        ];

        return in_array($message, $greetings);
    }

    /**
     * Check if the message is a farewell (in multiple languages).
     */
    protected function isFarewell($message)
    {
        $farewells = [
            'goodbye', 'bye', 'au revoir', 'adieu', 'وداعا', 'مع السلامة', 'adios', 'tschüss'
        ];

        return in_array($message, $farewells);
    }

    /**
     * Get a predefined response for a greeting.
     */
    protected function getGreetingResponse()
    {
        return "Hello! How can I assist you today?";
    }

    /**
     * Get a predefined response for a farewell.
     */
    protected function getFarewellResponse()
    {
        return "Goodbye! Have a great day!";
    }
}