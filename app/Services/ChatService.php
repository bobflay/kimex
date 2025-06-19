<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Chat;
use App\Models\Bot;
use Log;
use Carbon\Carbon;

class ChatService
{
    /**
     * Log the chat information into the database.
     *
     * @param string $wa_id The WhatsApp ID of the client.
     * @param string $name The name of the client.
     * @param string $question The question asked by the user.
     * @param string $answer The AI-generated response.
     *
     * @return void
     */

    public function getLastQuestions($wa_id, $limit = 5,$bot_id)
    {
        $client = Client::where('phone',$wa_id)->get()->first();
        if(!is_null($client))
        {
            $chats = Chat::where('client_id',$client->id)->where('bot_id',$bot_id)->orderBy('created_at','desc')->limit($limit)->pluck('answer','question')->toArray();
            return implode(';',$chats);
        }

        return "";

    }

    public function getUserQuestionsToday($wa_id,$bot_id)
    {
        $client = Client::where('phone',$wa_id)->get()->first();
        if(!is_null($client))
        {
            $chats = Chat::where('client_id', $client->id)
            ->where('bot_id', $bot_id)
            ->whereDate('created_at', Carbon::today()) // Filters chats created today
            ->count('question'); // Count the number of questions
            return $chats;
        }

        return 0;
    }


    

    public function logChat($phone_number_id, $wa_id, $name, $question, $answer, $type, $media_url = null)
    {
        // Find or create the client
        $client = Client::firstOrCreate(
            ['phone' => $wa_id],
            ['name' => $name]
        );
    
        // Find the bot associated with the phone number
        $bot = Bot::where('phone_number_id', $phone_number_id)->first();
    
        // Prepare the data for the chat
        $chatData = [
            'client_id' => $client->id,
            'question' => $question,
            'answer' => $answer,
            'bot_id' => $bot->id,
            'type' => $type,
        ];
    
        // Check if the type is audio or image and fill the appropriate URL field
        if ($type === 'audio') {
            $chatData['audio_url'] = $media_url;
        } elseif ($type === 'image') {
            $chatData['image_url'] = $media_url;
        }
    
        // Log the chat interaction
        Chat::create($chatData);
    
        Log::info("Chat logged for client:", [
            'client_id' => $client->id,
            'question' => $question,
            'answer' => $answer,
            'media_type' => $type,
            'media_url' => $media_url,
        ]);
    }


}