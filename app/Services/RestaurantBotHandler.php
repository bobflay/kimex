<?php

namespace App\Services;
use Log;
use App\Models\Bot;
use Http;
use Exception;

class RestaurantBotHandler implements BotHandlerInterface
{
    protected $openAi;
    protected $botService;
    protected $chatService;
    protected $restaurantData;
    protected $token;

    public function __construct(OpenAi $openAi, RestaurantData $restaurantData, BotService $botService, ChatService $chatService)
    {
        $this->openAi = $openAi;
        $this->botService = $botService;
        $this->restaurantData = $restaurantData;
        $this->chatService = $chatService;
    }

    public function handleConversation($value, $phoneNumberId)
    {
        // Extract basic contact and message data
        $wa_id = $this->getWaId($value);
        $name = $this->getName($value);
        
        $bot = $this->getBot($phoneNumberId);
        $this->token = $bot->access_token; // Set the token once here

        $message_type = $this->getMessageType($value);
        $message_data = $this->getMessageData($value, $message_type);
    
        Log::info($value);
        Log::info("Message type: $message_type");
        Log::info("Message data: " . json_encode($message_data));

        if ($message_data['message'] !== 'No message') {
            // Process and respond based on the extracted message
            $this->processAndRespond($wa_id, $phoneNumberId, $message_data, $name, $message_type,$message_data['media_url']);
        }
    }

    private function getMessageData($value, $message_type)
    {
        $messages = $value['messages'][0] ?? [];
        
        if ($message_type === 'text') {
            return [
                'message' => $messages['text']['body'] ?? 'No message',
                'media_url' => null,
                'caption' => null,
            ];
        } elseif ($message_type === 'audio') {
            $mediaId = $messages['audio']['id'] ?? null;
            if ($mediaId) {
                $audioUrl = $this->downloadMedia($mediaId);
                return [
                    'message' => $this->transcribeAudio($audioUrl),
                    'media_url' => $audioUrl,
                    'caption' => null,
                ];
            }
        } elseif ($message_type === 'image') {

            $mediaId = $messages['image']['id'] ?? null;
            $caption = $messages['image']['caption'] ?? 'No caption';
            if ($mediaId) {
                $imageUrl = $this->downloadMedia($mediaId);

                $media_object = [
                    'message' => 'Image received',
                    'media_url' => $imageUrl,
                    'caption' => $caption,
                ];
                Log::info("media object");

                return $media_object;
            }
        }

        return [
            'message' => 'No message',
            'media_url' => null,
            'caption' => null,
        ];
    }
    
    private function getWaId($value)
    {
        $contacts = $value['contacts'][0] ?? [];
        return $contacts['wa_id'] ?? 'Unknown';
    }
    
    private function getName($value)
    {
        $contacts = $value['contacts'][0] ?? [];
        return $contacts['profile']['name'] ?? 'Unknown';
    }
    
    private function getMessageType($value)
    {
        $messages = $value['messages'][0] ?? [];
        return $messages['type'] ?? 'text'; // Default to 'text' type
    }
    
    private function getMessageText($value, $message_type)
    {
        $messages = $value['messages'][0] ?? [];
        
        if ($message_type === 'text') {
            return $messages['text']['body'] ?? 'No message';
        } elseif ($message_type === 'audio') {
            $mediaId = $messages['audio']['id'] ?? null;
            if ($mediaId) {
                $audioUrl = $this->downloadMedia($mediaId);
                return $this->transcribeAudio($audioUrl);
            }
        }
    
        return 'No message';
    }
    
    private function processAndRespond($wa_id, $phoneNumberId, $message_data, $name, $message_type)
    {
        // Retrieve bot and menu data
        $menuData = $this->getMenuData();
        $bot = $this->getBot($phoneNumberId);
        
        // Generate the prompt based on the conversation history
        $previous_questions_text = $this->chatService->getLastQuestions($wa_id, 5);
        $prompt = $this->generatePrompt($bot, $message_data['message'], $previous_questions_text, $menuData);
        
        // Get AI response and send it
        $ai_response = $this->openAi->getResponse($prompt);
        $this->botService->sendReply($wa_id, $ai_response, $bot->access_token, $phoneNumberId);
        
        // Log the conversation, including media URL and caption if present
        Log::info("Message: " . $message_data['message']);
        if ($message_data['media_url']) {
            Log::info("Media URL: " . $message_data['media_url']);
        }
        if ($message_data['caption']) {
            Log::info("Caption: " . $message_data['caption']);
        }
        
        // Log the conversation
        $this->chatService->logChat($phoneNumberId, $wa_id, $name, $message_data['message'], $ai_response, $message_type,$message_data['media_url']);
    }
    
    private function getBot($phoneNumberId)
    {
        return Bot::where('phone_number_id', $phoneNumberId)->first();
    }
    
    private function generatePrompt($bot, $message_text, $previous_questions_text, $menuData)
    {
        return "You are a Fintech customer service assistant helping users with inquiries related to Push CI.
        Respond only with relevant Push CI information.
        Your location is: {$bot->main_location},
        Your opening hours are: {$bot->opening_hours},
        Your name is: {$bot->name},
        Previous questions: $previous_questions_text.
        If the user asks about an issue with their transactions, ask them to provide more details about the transaction and respond accordingly.
        Do not reply to previous questions if the user greets or thanks you.
        exchange rate: 1 euro = 681 Fcfa and 1 usd = 663 Fcfa,
        card delivery is only limited to Abidjan, while other cities customers can retrive their card from our point of sales, tell them to contact customer service to get information about the nearest point of sale.
        to get information about the nearest point of sales to you, open Push CI and then click on the side bar and then on the option Trouver une agence.

        Respond only when necessary and avoid sending details if the user simply greets or thanks you.
        reply shortly with a greeting message when user greet you, and thank him when the user thank you or say something nice to you.
        
        
        User question: $message_text, and additional data: " . json_encode($menuData) . ".";
    }
    
    private function downloadMedia($mediaId)
    {
        $response = Http::withToken($this->token)->get("https://graph.facebook.com/v12.0/$mediaId");
        Log::info("Media response");
        Log::info($response->body());
        
        if ($response->successful()) {
            $mediaUrl = $response['url'] ?? null; // Extract the URL correctly
            if(!is_null($mediaUrl))
            {
                $mediaUrl = $this->downloadImageFile($mediaUrl);
            }
            return $mediaUrl;
        }

        Log::error("Failed to download media.");
        return null;
    }
    
    private function transcribeAudio($audioUrl)
    {
        if (!$audioUrl) {
            Log::error("Audio URL is missing.");
            return "No audio to transcribe.";
        }

        Log::info("audioooooo_urllllllllllll");
        Log::info($audioUrl);
        // Download the audio file from the provided URL
        $audioFilePath = $this->downloadAudioFile($audioUrl);

        Log::info("audio file path -----------");
        Log::info($audioFilePath);
        
    
        // Prepare the request to OpenAI's Whisper API for audio transcription
        $response = Http::withToken(env('OPEN_AI_TOKEN'))->attach(
            'file', fopen($audioFilePath, 'rb'), 'audio.ogg'  // Ensure the file is opened in binary mode
        )->post('https://api.openai.com/v1/audio/transcriptions', [
            'model' => 'whisper-1', // Use the correct Whisper model for transcription
            'language' => 'en'  // Specify the language for transcription (if required)
        ]);
    
        // Check if the response is successful
        if ($response->successful()) {
            return $response->json()['text'];  // The transcribed text from the audio file
        }
    
        // If the request fails, return a default message
        Log::error('Audio transcription failed: ' . $response->body());
        return "Failed to transcribe audio.";
    }
    
    private function downloadAudioFile($audioUrl)
    {
        // Generate a unique file path for the OGG file
        $filePath = storage_path('app/public/audio/' . uniqid() . '.ogg');
        
        // Construct the cURL command as it would be used in the terminal
        $curlCommand = "curl -o {$filePath} \"$audioUrl\"";
        
        // Execute the cURL command using exec
        exec($curlCommand, $output, $returnVar);
        
        // Check if the command was successful
        if ($returnVar !== 0) {
            throw new Exception('Error downloading file with cURL.');
        }
        
        // Return the file path of the downloaded file
        return $filePath;
    }

    private function downloadImageFile($imageUrl)
    {
        // Generate a unique file path for the JPEG file
        $filePath = storage_path('app/public/images/' . uniqid() . '.jpeg');
        
        // Retrieve the token from $this->token
        $token = $this->token;
        
        // Construct the cURL command as it would be used in the terminal, with the Authorization header
        $curlCommand = "curl -H 'Authorization: Bearer {$token}' -o {$filePath} \"{$imageUrl}\"";
        Log::info("Curl Command");
        Log::info($curlCommand);
        // Execute the cURL command using exec
        exec($curlCommand, $output, $returnVar);
        
        // Check if the command was successful
        if ($returnVar !== 0) {
            throw new Exception('Error downloading file with cURL.');
        }
        
        // Return the file path of the downloaded file

        Log::info($filePath);
        $filePath = str_replace('/home/forge/xflight/storage/app/public/', '', $filePath);
        Log::info("immmmage urlllllllllllll --------------------------");
        Log::info($filePath);
        return $filePath;
    }
    

    private function getMenuData()
    {
        // Logic to retrieve menu or restaurant-related data
        return $this->restaurantData->getData();
    }
}