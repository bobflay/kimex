<?php

namespace App\Services;

use Log;
use App\Models\Bot;
use App\Models\Client;
use App\Models\Refugee;
use Http;
use Exception;
use Imagick;
use ImagickDraw;
use ImagickPixel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class RefugeeBotHandler implements BotHandlerInterface
{
    protected $openAi;
    protected $botService;
    protected $chatService;
    protected $restaurantData;
    protected $token;
    protected $bot_id;
    protected $wa_id;
    protected $phoneNumberId;

    public function __construct(OpenAi $openAi, RestaurantData $restaurantData, BotService $botService, ChatService $chatService)
    {
        $this->openAi = $openAi;
        $this->botService = $botService;
        $this->restaurantData = $restaurantData;
        $this->chatService = $chatService;
    }

    public function handleConversation($value, $phoneNumberId)
    {
        $wa_id = $this->getWaId($value);
        $this->wa_id = $wa_id;
        $this->phoneNumberId = $phoneNumberId;

        $name = $this->getName($value);
        Log::info("PPPPHONNNNE NUMBER ID");
        Log::info($phoneNumberId);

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
        $menuData = $this->getMenuData();
        
        $bot = $this->getBot($phoneNumberId);
    
        $previous_questions_text = $this->chatService->getLastQuestions($wa_id, 25,$bot->id);
    
        $prompt = $this->generatePrompt($bot, $message_data['message'], $previous_questions_text, $menuData);
    
        $ai_response = $this->openAi->getResponse($prompt, $bot);
    
        // Check if the AI response contains the refugee ID card section
        if (strpos($message_data['message'], 'done') !== false) {
            // Call function to process refugee data from AI response
            $this->processRefugeeData($ai_response);
        }
    
        $this->botService->sendReply($wa_id, $ai_response, $bot->access_token, $phoneNumberId);
    
        Log::info("Message: " . $message_data['message']);
        if (isset($message_data['media_url'])) {
            Log::info("Media URL: " . $message_data['media_url']);
        }
        if (isset($message_data['caption'])) {
            Log::info("Caption: " . $message_data['caption']);
        }
    
        $this->chatService->logChat($phoneNumberId, $wa_id, $name, $message_data['message'], $ai_response, $message_type, $message_data['media_url'] ?? null);
    }

    private function processRefugeeData($ai_response)
    {
        $data = [];
    
        // Full Name
        if (preg_match('/Full Name:\s*(.+)/', $ai_response, $matches)) {
            $data['full_name'] = trim($matches[1]);
        } else {
            $data['full_name'] = null;
        }
    
        // Date of Birth
        if (preg_match('/Date of Birth:\s*(.+)/', $ai_response, $matches)) {
            try {
                $date = trim($matches[1]);
                $data['date_of_birth']=str_replace(',','-',$date);
            } catch (\Exception $e) {
                Log::error("Date format error: " . $e->getMessage());
                $data['date_of_birth'] = null; // Set to null if parsing fails
            }
        } else {
            $data['date_of_birth'] = null;
        }
    
        // Gender
        if (preg_match('/Gender:\s*(.+)/', $ai_response, $matches)) {
            $data['gender'] = str_replace('*','',trim($matches[1]));
        } else {
            $data['gender'] = null;
        }
    
        // Nationality
        if (preg_match('/Nationality:\s*(.+)/', $ai_response, $matches)) {
            $data['nationality'] = trim($matches[1]);
        } else {
            $data['nationality'] = null;
        }
    
        // Current Location
        if (preg_match('/Current Location:\s*(.+)/', $ai_response, $matches)) {
            $data['location'] = trim($matches[1]);
        } else {
            $data['location'] = null;
        }
    
        // Emergency Contact
        if (preg_match('/Emergency Contact:\s*(.+)/', $ai_response, $matches)) {
            $data['emergency_contact'] = trim($matches[1]);
        } else {
            $data['emergency_contact'] = null;
        }
    
        // Health Conditions / Allergies
        if (preg_match('/Health Conditions\/Allergies:\s*(.+)/', $ai_response, $matches)) {
            $data['health_info'] = trim($matches[1]);
        } else {
            $data['health_info'] = null;
        }
    
        // Dependents
        if (preg_match('/Dependents:\s*(.+)/', $ai_response, $matches)) {
            $data['dependents_details'] = trim($matches[1]);
        } else {
            $data['dependents_details'] = null;
        }
    
        // Special Needs
        if (preg_match('/Special Needs:\s*(.+)/', $ai_response, $matches)) {
            $data['aid_required'] = trim($matches[1]);
        } else {
            $data['aid_required'] = null;
        }
    
        $refugee = \App\Models\Refugee::firstOrCreate(
            ['contact_number' => $this->wa_id], // Condition to find the refugee by wa_id
            [
                'full_name' => $data['full_name'],
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'nationality' => $data['nationality'],
                'location' => $data['location'],
                'contact_number' => $this->wa_id, // Optionally set this to the wa_id or another field
                'emergency_contact' => $data['emergency_contact'],
                'health_info' => $data['health_info'],
                'dependents_details' => $data['dependents_details'],
                'aid_required' => $data['aid_required'],
                'unique_id' => $this->generateUniqueId(), // Generate a unique ID for the refugee
            ]
        );

        if($refugee)
        {
            // $this->generateRefugeeCard($refugee);
            $this->generateAdvancedRefugeeCard($refugee);
        }
    
        Log::info("Refugee record created: " . $refugee->id);
    }

    /**
     * Generate a unique ID for the refugee.
     *
     * @return string
     */
    private function generateUniqueId()
    {
        return 'REF-' . strtoupper(uniqid());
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
        // Check and handle menuData
        $menuData = $menuData ?? []; // Default to empty array if null
        $encodedMenuData = json_encode($menuData);
        
        // Log menuData and encoded version
        Log::info("Raw Menu Data: " . print_r($menuData, true));
        Log::info("Encoded Menu Data: " . $encodedMenuData);
        
        // Fallback if encoding fails
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error("JSON encoding error: " . json_last_error_msg());
            $encodedMenuData = json_encode(['default_key' => 'default_value']);
        }
        
        // Generate the prompt
        $prompt = $bot->prompt; // Fetch from DB
        $refugee = Refugee::where('contact_number',$this->wa_id)->get()->first();
        if(!is_null($refugee))
        {
            $message = "don't ask to create a refugee card. ";
        }else{
            $message = "ask him if he want to create a refugee card, ";
        }

        $latest_image = $this->getLatestPhotoUploadedByTheUser();

        // Replace placeholders with dynamic data
        $prompt = str_replace([
            '{main_location}', 
            '{opening_hours}', 
            '{name}', 
            '{previous_questions}', 
            '{message_text}', 
            '{menu_data}',
            '{latest_image}'
        ], [
            $bot->main_location, 
            $bot->opening_hours, 
            $bot->name, 
            $previous_questions_text, 
            $message_text, 
            $encodedMenuData,
            $latest_image
        ], $prompt);

        Log::info("Final Prompt: " . $prompt);

        return $prompt;
    }

    private function getMenuData()
    {
        return $this->restaurantData->getData($this->bot_id);
    }

    public function generateRefugeeCard(\App\Models\Refugee $refugee)
    {
        // Generate the QR Code
        $qrCode = QrCode::format('png')->size(200)->generate($refugee->unique_id);
    
        // Create a blank image with more height for better layout
        $width = 700;
        $height = 500;
        $image = imagecreatetruecolor($width, $height);
    
        // Set background color
        $backgroundColor = imagecolorallocate($image, 255, 255, 255); // White
        imagefill($image, 0, 0, $backgroundColor);
    
        // Set text color and border color
        $textColor = imagecolorallocate($image, 0, 0, 0); // Black
        $borderColor = imagecolorallocate($image, 0, 0, 0); // Black
    
        // Load font
        $font = public_path('Arimo-Regular.ttf'); // Replace with the correct font path
    
        // Title text: Refugee ID Card (Larger font for title)
        imagettftext($image, 24, 0, 20, 50, $textColor, $font, 'Refugee ID Card');
    
        // Refugee information with spacing between each line
        $text = "Full Name: {$refugee->full_name}\n" .
                "Date of Birth: {$refugee->date_of_birth->format('d/m/Y')}\n" .
                "Gender: {$refugee->gender}\n" .
                "Nationality: {$refugee->nationality}\n" .
                "Current Location: {$refugee->location}\n" .
                "Emergency Contact: {$refugee->emergency_contact}\n" .
                "Health Info: {$refugee->health_info}\n" .
                "Dependents: {$refugee->dependents_details}\n";
    
        // Add refugee information text to the image with proper line spacing
        $lines = explode("\n", $text);
        $yPosition = 100;
        foreach ($lines as $line) {
            imagettftext($image, 16, 0, 20, $yPosition, $textColor, $font, $line);
            $yPosition += 30; // Adjust line height for better spacing
        }
    
        // Create the QR code image resource from the binary QR code data
        $qrCodeImage = imagecreatefromstring($qrCode);
    
        // Add a border around the QR code
        $qrX = 500; // X-coordinate to position the QR code to the right
        $qrY = 100; // Y-coordinate for the QR code placement
        imagecopy($image, $qrCodeImage, $qrX, $qrY, 0, 0, imagesx($qrCodeImage), imagesy($qrCodeImage));
    
        // Draw a border around the QR code for a cleaner look
        imagerectangle($image, $qrX - 1, $qrY - 1, $qrX + 200 + 1, $qrY + 200 + 1, $borderColor);
    
        // Save the image or send it as a response
        $fileName = 'refugee_card_' . $refugee->id . '.png';
        $filePath = storage_path('app/public/' . $fileName);
    
        imagepng($image, $filePath); // Save the image
    
        // Clean up resources
        imagedestroy($image);
        imagedestroy($qrCodeImage);
    
        Log::info("Image URL: " . $filePath);
    
        // Construct the image URL
        $imageUrl = 'https://xflight.xpertbotacademy.online/storage/' . $fileName;
    
        // Send the image URL via the bot service
        $this->botService->sendImageOnly($this->wa_id, $imageUrl, $this->token, $this->phoneNumberId);
    }


    public function generateAdvancedRefugeeCard(\App\Models\Refugee $refugee)
    {
        // Set up image size
        $width = 1000;
        $height = 600;
        $image = new Imagick();
        $image->newImage($width, $height, new ImagickPixel('white'));
        $image->setImageFormat('png');
    
        // Create a draw object for adding text and lines
        $draw = new ImagickDraw();
        $draw->setFillColor(new ImagickPixel('black'));
        $draw->setFontSize(30);
        $fontPath = public_path('Arimo-Regular.ttf'); // Use a bold font for emphasis
        $draw->setFont($fontPath);
    
        // Title of the card (aligned left, starting from x=50)
        $draw->setFontSize(50);
        $image->annotateImage($draw, 50, 100, 0, 'REFUGEE IDENTIFICATION CARD');
    
        // Add ID Number section prominently
        $draw->setFontSize(40);
        $image->annotateImage($draw, 50, 180, 0, 'ID NO: ' . $refugee->unique_id);
    
        // Define Y position for profile picture, text, and QR code to align them on the same line
        $commonYPosition = 250;
    
        // Load the refugee photo and position it on the left
        $profilePhoto = $this->getLatestPhotoUploadedByTheUser();
        if(!is_null($profilePhoto))
        {
            $profilePhotoPath = $profilePhoto;
        }else{
            $profilePhotoPath = public_path('storage/images/66f21421c01ec.jpeg'); // Specify the path to the refugee's photo

        }

        $profilePhoto = new Imagick($profilePhotoPath);
        $profilePhoto->resizeImage(200, 200, Imagick::FILTER_LANCZOS, 1);
        $image->compositeImage($profilePhoto, Imagick::COMPOSITE_DEFAULT, 50, $commonYPosition);

    
        // Add refugee details with labels and position them centrally
        $draw->setFontSize(25);
        $details = "Full Name: {$refugee->full_name}\n" .
                    "Date of Birth: {$refugee->date_of_birth->format('d/m/Y')}\n" .
                    "Gender: {$refugee->gender}\n" .
                    "Nationality: {$refugee->nationality}\n" .
                    "Current Location: {$refugee->location}\n" .
                    "Emergency Contact: {$refugee->emergency_contact}\n" .
                    "Health Info: {$refugee->health_info}\n" .
                    "Dependents: {$refugee->dependents_details}";
    
        // Position the refugee details in the middle
        $yPosition = $commonYPosition + 30;  // Adjust starting Y-position slightly below the image
        $lines = explode("\n", $details);
        foreach ($lines as $line) {
            $image->annotateImage($draw, 300, $yPosition, 0, $line);
            $yPosition += 35; // Increase spacing between lines
        }
    
        // Generate QR code for refugee unique ID and position it to the right
        $qr_url = 'https://xflight.xpertbotacademy.online/refugees/'.$refugee->unique_id;
        $qrCodeData = QrCode::format('png')->size(200)->generate($qr_url);
        $qrCode = new Imagick();
        $qrCode->readImageBlob($qrCodeData);
        $image->compositeImage($qrCode, Imagick::COMPOSITE_DEFAULT, 750, $commonYPosition);
    
        // Save the image or send it as a response
        $fileName = 'refugee_card_' . $refugee->id . '.png';
        $filePath = storage_path('app/public/' . $fileName);
    
        $image->writeImage($filePath);
    
        // Clean up resources
        $image->clear();
        $image->destroy();
    
        Log::info("Image URL: " . $filePath);
    
        // Construct the image URL and send via bot service
        $imageUrl = 'https://xflight.xpertbotacademy.online/storage/' . $fileName;
        $this->botService->sendImageOnly($this->wa_id, $imageUrl, $this->token, $this->phoneNumberId);
    }

    public function getLatestPhotoUploadedByTheUser()
    {
        $client = Client::where('phone',$this->wa_id)->get()->first();
        $media = $client->chats()->where('type','image')->orderByDesc('created_at')->get()->first();
        if(!is_null($media))
        {
            return 'https://xflight.xpertbotacademy.online/storage/' . $media->image_url ;
        }
        return null;
    }
}