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
        try {
            $response = Http::withToken($accessToken)->post("https://graph.facebook.com/v16.0/$phoneNumberId/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $wa_id,
                'type' => 'text',
                'text' => [
                    'body' => $responseMessage,
                ],
            ]);

            // Log the response from the WhatsApp API
            if ($response->successful()) {
                Log::info("Reply successfully sent to WhatsApp user:", ['wa_id' => $wa_id, 'message' => $responseMessage]);
            } else {
                Log::error("Failed to send reply to WhatsApp user:", [
                    'wa_id' => $wa_id,
                    'response' => $response->json(),
                ]);
            }
        } catch (\Exception $e) {
            // Log any exceptions that occur during the request
            Log::error("Exception occurred while sending reply:", [
                'wa_id' => $wa_id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}