<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BotService
{
    /**
     * Send a reply to a WhatsApp contact.
     *
     * @param string $wa_id WhatsApp ID of the recipient.
     * @param string $responseMessage The message or media URL to send.
     * @param string $accessToken The access token for the WhatsApp API.
     * @param string $phoneNumberId The phone number ID to send the message from.
     * @param string $messageType The type of message to send ('text' or 'image'). Default is 'text'.
     *
     * @return void
     */
    public function sendReply($wa_id, $responseMessage, $accessToken, $phoneNumberId, $messageType = 'text')
    {
        // Define the maximum character limit for WhatsApp text messages
        $maxLength = 4096;
    
        // Split the message into text and images
        $parts = $this->splitMessage($responseMessage);
        $textMessage = $parts['text'];
        $images = $parts['images'];

        try {
            // Send the text message first
            if (strlen($textMessage) > 0) {
                if (strlen($textMessage) > $maxLength) {
                    // Split the message into chunks of $maxLength characters
                    $messageChunks = str_split($textMessage, $maxLength);
                    // Send each chunk as a separate message
                    foreach ($messageChunks as $chunk) {
                        $this->sendMessageChunk($wa_id, $chunk, $accessToken, $phoneNumberId, 'text');
                        sleep(1);
                    }
                } else {
                    // Send the text message as it is
                    $this->sendMessageChunk($wa_id, $textMessage, $accessToken, $phoneNumberId, 'text');
                }
            }

            // Send image messages if any
            foreach ($images as $image) {
                $this->sendMessageChunk($wa_id, $image, $accessToken, $phoneNumberId, 'image');
                sleep(1); // Add a slight delay between sending each image
            }

        } catch (\Exception $e) {
            // Log any exceptions that occur during the request
            Log::error("Exception occurred while sending reply:", [
                'wa_id' => $wa_id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function sendMessageChunk($wa_id, $message, $accessToken, $phoneNumberId, $messageType)
    {
        try {
            // Prepare the payload based on message type
            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $wa_id,
            ];
    
            if ($messageType === 'text') {
                $payload['type'] = 'text';
                $payload['text'] = ['body' => $message];
            } elseif ($messageType === 'image') {
                $payload['type'] = 'image';
                $payload['image'] = ['link' => $message]; // $message will be the media URL
            }

            $post_url = "https://graph.facebook.com/v16.0/$phoneNumberId/messages";
            Log::info("post_url: ", [$post_url]);
            
            // Send the request
            $response = Http::withToken($accessToken)->post($post_url, $payload);
    
            // Log the response from the WhatsApp API
            if ($response->successful()) {
                Log::info("Message successfully sent to WhatsApp user:", [
                    'wa_id' => $wa_id, 
                    'message' => $message,
                    'type' => $messageType
                ]);
            } else {
                Log::error("Failed to send message to WhatsApp user:", [
                    'wa_id' => $wa_id,
                    'response' => $response->json(),
                ]);
            }
        } catch (\Exception $e) {
            // Log any exceptions that occur during the request
            Log::error("Exception occurred while sending message chunk:", [
                'wa_id' => $wa_id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Split the message into text and images, adding a URL prefix to images.
     *
     * @param string $message The input message.
     * @return array Contains 'text' and 'images' keys.
     */
    private function splitMessage($message)
    {
        // Adjust the pattern to match any image markdown format with an image URL ending in common image extensions
        $imagePattern = '/!\[.*?\]\((https?:\/\/[^\s]+?\.(?:jpg|jpeg|png|gif|bmp|webp))\)/i';
        $urlPrefix = 'https://xflight.xpertbotacademy.online/storage/';
        $text = $message;
        $images = [];
    
        // Find all image matches based on the updated pattern
        preg_match_all($imagePattern, $message, $matches);
    
        // Process each found image URL
        if (!empty($matches[1])) {
            foreach ($matches[1] as $imageUrl) {
                // Add the required prefix to image URLs
                $prefixedUrl = $urlPrefix . basename($imageUrl); // Append the prefix with the image file name
                $images[] = $prefixedUrl;
    
                // Remove the image markdown syntax (including URL) from the text
                $text = str_replace("![$imageUrl]", '', $text);
            }
        }
    
        // Remove any remaining image markdown syntax from the text
        $text = preg_replace($imagePattern, '', $text);
    
        // Trim extra spaces or line breaks from the text
        $text = trim($text);
        $obj = [
            'text' => $text,
            'images' => $images
        ];

        Log::info("Image object");
        Log::info($obj);

        
        return $obj;
    }

    public function sendImageOnly($wa_id, $imageUrl, $accessToken, $phoneNumberId)
    {
        try {
            // Prepare the payload for the image
            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $wa_id,
                'type' => 'image',
                'image' => ['link' => $imageUrl], // $imageUrl is the media URL
            ];

            // Send the request to the WhatsApp API
            $response = Http::withToken($accessToken)->post("https://graph.facebook.com/v16.0/$phoneNumberId/messages", $payload);

            // Log the response from the WhatsApp API
            if ($response->successful()) {
                Log::info("Image successfully sent to WhatsApp user:", [
                    'wa_id' => $wa_id, 
                    'image_url' => $imageUrl,
                ]);
            } else {
                Log::error("Failed to send image to WhatsApp user:", [
                    'wa_id' => $wa_id,
                    'response' => $response->json(),
                ]);
            }
        } catch (\Exception $e) {
            // Log any exceptions that occur during the request
            Log::error("Exception occurred while sending image:", [
                'wa_id' => $wa_id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}