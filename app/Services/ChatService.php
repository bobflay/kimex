<?php

namespace App\Services;

use App\Models\Traveler;
use App\Models\Chat;
use Log;

class ChatService
{
    /**
     * Log the chat information into the database.
     *
     * @param string $wa_id The WhatsApp ID of the traveler.
     * @param string $name The name of the traveler.
     * @param string $question The question asked by the user.
     * @param string $answer The AI-generated response.
     *
     * @return void
     */
    public function logChat($wa_id, $name, $question, $answer)
    {
        // Find or create the traveler
        $traveler = Traveler::firstOrCreate(
            ['phone' => $wa_id],
            ['name' => $name]
        );

        // Log the chat interaction
        Chat::create([
            'traveler_id' => $traveler->id,
            'question' => $question,
            'answer' => $answer,
        ]);

        Log::info("Chat logged for traveler:", [
            'traveler_id' => $traveler->id,
            'question' => $question,
            'answer' => $answer,
        ]);
    }
}