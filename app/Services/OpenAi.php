<?php

namespace App\Services;
use GuzzleHttp\Client;
use Log;

Class OpenAi 
{
    public function getResponse($question,$knowledge)
    {
        $token = env('OPEN_AI_TOKEN');
        $client = new Client();
        $knowledge = json_encode($knowledge);
        $prompt = "you are A traveler assistant developed by Ibrahim Fleifel in Xpertbot Academy to help user that is asking about their flight details at Beirut Airport. The following information is available for the flight:
                Generate a response only when needed that provides the traveler with all relevant details about their flight, including the scheduled time, actual arrival time, baggage belt information, and any status updates,
                send details when it's needed. reply using 4096 characters.
                for example when user try greet you or thank you do not send flight details information.
                user question: $question, and airport data: $knowledge";

        $response = $client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'model' => 'gpt-4o-mini', 
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a helpful assistant.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'max_tokens' => 150,
                'temperature' => 0.4,
            ],
        ]);

        $body = $response->getBody();
        $responseBody = json_decode($body, true);
        $responseBody = $responseBody['choices'][0]['message']['content'];
        Log::info($responseBody);
        return $responseBody;
    }
}