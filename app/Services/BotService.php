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
     * @param string $responseMessage The message to send.
     * @param string $accessToken The access token for the WhatsApp API.
     * @param string $phoneNumberId The phone number ID to send the message from.
     *
     * @return void
     */
    public function sendReply($wa_id, $responseMessage, $accessToken, $phoneNumberId)
    {
        // Define the maximum character limit for WhatsApp messages
        $maxLength = 4096;
    
        try {
            // Check if the message exceeds the limit
            if (strlen($responseMessage) > $maxLength) {
                // Split the message into chunks of $maxLength characters
                $messageChunks = str_split($responseMessage, $maxLength);
    
                // Send each chunk as a separate message
                foreach ($messageChunks as $chunk) {
                    $this->sendMessageChunk($wa_id, $chunk, $accessToken, $phoneNumberId);
                    sleep(1);
                }
            } else {
                // If the message is within the limit, send it as is
                $this->sendMessageChunk($wa_id, $responseMessage, $accessToken, $phoneNumberId);
            }
    
        } catch (\Exception $e) {
            // Log any exceptions that occur during the request
            Log::error("Exception occurred while sending reply:", [
                'wa_id' => $wa_id,
                'error' => $e->getMessage(),
            ]);
        }
    }
    
    private function sendMessageChunk($wa_id, $message, $accessToken, $phoneNumberId)
    {
        try {
            $response = Http::withToken($accessToken)->post("https://graph.facebook.com/v16.0/$phoneNumberId/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $wa_id,
                'type' => 'text',
                'text' => [
                    'body' => $message,
                ],
            ]);
    
            // Log the response from the WhatsApp API
            if ($response->successful()) {
                Log::info("Reply successfully sent to WhatsApp user:", ['wa_id' => $wa_id, 'message' => $message]);
            } else {
                Log::error("Failed to send reply to WhatsApp user:", [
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
}