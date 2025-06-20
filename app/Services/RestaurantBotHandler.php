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
    protected $restaurantAssistant;
    protected $token;
    protected $bot_id;

    public function __construct(OpenAi $openAi, RestaurantData $restaurantData, BotService $botService, ChatService $chatService, RestaurantAssistantService $restaurantAssistant)
    {
        $this->openAi = $openAi;
        $this->botService = $botService;
        $this->restaurantData = $restaurantData;
        $this->chatService = $chatService;
        $this->restaurantAssistant = $restaurantAssistant;
    }

    public function handleConversation($value, $phoneNumberId)
    {
        Log::info("Handling conversation from Restaurant Bot Handler class for phone_number_id: $phoneNumberId");
        $wa_id = $this->getWaId($value);
        $name = $this->getName($value);

        $bot = $this->getBot($phoneNumberId);
        $this->token = $bot->access_token; // Ensure the token is set once and reused

        $message_type = $this->getMessageType($value);
        $message_data = $this->getMessageData($value, $message_type);

        Log::info($value);
        Log::info("Message type: $message_type");
        Log::info("Message data: " . json_encode($message_data));

        if ($message_data['message'] !== 'No message') {
            // If the message contains an image, analyze it
            if ($message_type === 'image') {
                $analysis_result = $this->analyzeImageWithChatGPT($message_data['media_url']);
                $message_data['message'] = "Image Analysis Result: " . $analysis_result;
            }

            $this->processAndRespond($wa_id, $phoneNumberId, $message_data, $name, $message_type);
        }
    }


    private function downloadAudio($mediaId)
    {
        $response = Http::withToken($this->token)->get("https://graph.facebook.com/v12.0/$mediaId");
        Log::info("Media response");
        Log::info($response->body());
        
        if ($response->successful()) {
            $mediaUrl = $response['url'] ?? null; // Extract the URL correctly
            if(!is_null($mediaUrl))
            {
                $mediaUrl = $this->downloadAudioFile($mediaUrl);
            }
            return $mediaUrl;
        }

        Log::error("Failed to download media.");
        return null;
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

    private function getMessageData($value, $message_type)
    {
        $messages = $value['messages'][0] ?? [];

        switch ($message_type) {
            case 'text':
                return [
                    'message' => $messages['text']['body'] ?? 'No message',
                    'media_url' => null,
                    'caption' => null,
                ];

            case 'audio':
                $mediaId = $messages['audio']['id'] ?? null;
                if ($mediaId) {
                    $audioUrl = $this->downloadAudio($mediaId);
                    return [
                        'message' => $this->transcribeAudio($audioUrl),
                        'media_url' => $audioUrl,
                        'caption' => null,
                    ];
                }
                break;

            case 'image':
                $mediaId = $messages['image']['id'] ?? null;
                $caption = $messages['image']['caption'] ?? 'No caption';
                if ($mediaId) {
                    $imageUrl = $this->downloadMedia($mediaId);
                    return [
                        'message' => 'Image received',
                        'media_url' => $imageUrl,
                        'caption' => $caption,
                    ];
                }
                break;
        }

        return [
            'message' => 'No message',
            'media_url' => null,
            'caption' => null,
        ];
    }


    private function transcribeAudio($audioUrl)
    {
        if (!$audioUrl) {
            Log::error("Audio URL is missing.");
            return "No audio to transcribe.";
        }
        $audioUrl = 'https://xflight.xpertbotacademy.online/storage/'.$audioUrl;
        $audioFilePath = $audioUrl;
        // Log the image URL for debugging purposes
        Log::info("Analyzing image: $audioUrl");

        Log::info("audioooooo_urllllllllllll");
        Log::info($audioUrl);
        // Download the audio file from the provided URL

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

    private function analyzeImageWithChatGPT($imageUrl)
    {
        // Ensure the image URL is available
        if (!$imageUrl) {
            return 'No image available for analysis.';
        }
        
        $imageUrl = 'https://xflight.xpertbotacademy.online/storage/'.$imageUrl;

        // Log the image URL for debugging purposes
        Log::info("Analyzing image: $imageUrl");
    
        // Construct the payload for the OpenAI API
        $payload = [
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'text',
                            'text' => 'What’s in this image?'
                        ],
                        [
                            'type' => 'image_url',
                            'image_url' => [
                                'url' => $imageUrl
                            ]
                        ]
                    ]
                ]
            ],
            'max_tokens' => 300
        ];
    
        // Send the request to OpenAI API
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . env('OPEN_AI_TOKEN')
        ])->post('https://api.openai.com/v1/chat/completions', $payload);
    
        // Check if the response is successful
        if ($response->successful()) {
            $result = $response->json();
            $analysisText = $result['choices'][0]['message']['content'] ?? 'No analysis found';
    
            Log::info("Image analysis result: $analysisText");
            return $analysisText;
        }
    
        // Log error if the API call failed
        Log::error('Image analysis failed: ' . $response->body());
        return "Image analysis failed.";
    }

    private function processAndRespond($wa_id, $phoneNumberId, $message_data, $name, $message_type)
    {
        // Extract keywords from user message for smart menu filtering
        $searchKeywords = $this->restaurantData->extractSearchKeywords($message_data['message']);
        $menuData = $this->getMenuData($searchKeywords);
        
        // If no items found with filtered search, use full menu as fallback
        if (empty(trim($searchKeywords)) || strpos($menuData, 'NO MATCHING MENU ITEMS FOUND') !== false) {
            $menuData = $this->getMenuData(); // Get full menu
        }
        
        $bot = $this->getBot($phoneNumberId);

        $questions_today = $this->chatService->getUserQuestionsToday($wa_id,$bot->id);
        Log::info("Questions_today-------");
        Log::info($questions_today);
        $bot_limit = $bot->limit;

        if(true )
        {
            // Use Assistant API instead of traditional prompt
            try {
                // Setup assistant if not exists
                if (!$bot->assistant_id) {
                    $this->restaurantAssistant->setupRestaurantAssistant($bot->id);
                    $bot->refresh(); // Reload bot with assistant_id
                }

                $ai_response = $this->restaurantAssistant->getResponse($bot->id, $wa_id, $message_data['message']);
                
                $this->botService->sendReply($wa_id, $ai_response, $bot->access_token, $phoneNumberId);
            } catch (\Exception $e) {
                Log::error('Assistant API failed, falling back to traditional method: ' . $e->getMessage());
                
                // Fallback to traditional method
                $previous_questions_text = $this->chatService->getLastQuestions($wa_id, 100,$bot->id);
                $prompt = $this->generatePrompt($bot, $message_data['message'], $previous_questions_text, $menuData);
                $ai_response = $this->openAi->getResponse($prompt,$bot);
                $this->botService->sendReply($wa_id, $ai_response, $bot->access_token, $phoneNumberId);
            }
    
            Log::info("Message: " . $message_data['message']);
            if ($message_data['media_url']) {
                Log::info("Media URL: " . $message_data['media_url']);
            }
            if ($message_data['caption']) {
                Log::info("Caption: " . $message_data['caption']);
            }
    
            $this->chatService->logChat($phoneNumberId, $wa_id, $name, $message_data['message'], $ai_response, $message_type, $message_data['media_url']);
        }else{

            $ai_response = "ChatBot limit exceeded.";
            $this->botService->sendReply($wa_id, $ai_response, $bot->access_token, $phoneNumberId);

        }


    }


    private function downloadAudioFile($audioUrl)
    {
        $filePath = storage_path('app/public/audio/' . uniqid() . '.ogg');
        $curlCommand = "curl -H 'Authorization: Bearer {$this->token}' -o {$filePath} \"{$audioUrl}\"";
        Log::info("Curl Command: " . $curlCommand);

        exec($curlCommand, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new Exception('Error downloading image file.');
        }

        Log::info("Image stored at: $filePath");
        return str_replace('/home/forge/xflight/storage/app/public/', '', $filePath);
    }

    private function downloadImageFile($imageUrl)
    {
        $filePath = storage_path('app/public/images/' . uniqid() . '.jpeg');
        $curlCommand = "curl -H 'Authorization: Bearer {$this->token}' -o {$filePath} \"{$imageUrl}\"";
        Log::info("Curl Command: " . $curlCommand);

        exec($curlCommand, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new Exception('Error downloading image file.');
        }

        Log::info("Image stored at: $filePath");
        return str_replace('/home/forge/xflight/storage/app/public/', '', $filePath);
    }

    private function getBot($phoneNumberId)
    {
        $bot =  Bot::where('phone_number_id', $phoneNumberId)->first();

        Log::info("Bot found: " . ($bot ? $bot->name : 'No bot found for phone_number_id: ' . $phoneNumberId));
        $this->bot_id = $bot->id;
        return $bot;
    }

    // private function generatePrompt($bot, $message_text, $previous_questions_text, $menuData)
    // {
    //     $prompt =  "You are a Fintech customer service assistant helping users with inquiries related to Push CI.
    //     Respond only with relevant Push CI information.
    //     Your location is: {$bot->main_location},
    //     Your opening hours are: {$bot->opening_hours},
    //     Your name is: {$bot->name},
    //     Previous questions: $previous_questions_text.
    //     If the user asks about an issue with their transactions, ask them to provide more details about the transaction and respond accordingly.
    //     Do not reply to previous questions if the user greets or thanks you.
    //     exchange rate: 1 euro = 681 Fcfa and 1 usd = 663 Fcfa,
    //     card delivery is only limited to Abidjan, while other cities customers can retrive their card from our point of sales, tell them to contact customer service to get information about the nearest point of sale.
    //     to get information about the nearest point of sales to you, open Push CI and then click on the side bar and then on the option Trouver une agence.

    //     Respond only when necessary and avoid sending details if the user simply greets or thanks you.
    //     reply shortly with a greeting message when user greet you, and thank him when the user thank you or say something nice to you.
    //     you might receive image analysis of a certain receipt, give the user a proper response
        
    //     User question: $message_text, and additional data: " . json_encode($menuData) . ".";

    //     Log::info($prompt);

    //     return $prompt;
    // }

    private function generatePrompt($bot, $message_text, $previous_questions_text, $menuData)
    {
        // Check and handle menuData (now CSV format)
        $menuData = $menuData ?? ''; // Default to empty string if null
        
        // Log CSV menu data
        Log::info("CSV Menu Data: " . $menuData);
        
        // Generate the prompt
        $prompt = $bot->prompt; // Fetch from DB

        // Replace placeholders with dynamic data
        $prompt = str_replace([
            '{main_location}', 
            '{opening_hours}', 
            '{name}', 
            '{previous_questions}', 
            '{message_text}', 
            '{menu_data}'
        ], [
            $bot->main_location, 
            $bot->opening_hours, 
            $bot->name, 
            $previous_questions_text, 
            $message_text, 
            $menuData
        ], $prompt);

        Log::info("Final Prompt: " . $prompt);

        return $prompt;
    }

    private function getMenuData($searchQuery = null)
    {
        return $this->restaurantData->getData($this->bot_id, $searchQuery);
    }
}