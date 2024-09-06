<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\OpenAi;
use App\Services\AirportData;
use App\Models\Traveler;
use App\Models\Chat;

class WhatsappController extends Controller
{
    protected $openAi;
    protected $airportData;

    public function __construct(OpenAi $openAi, AirportData $airportData)
    {
        $this->openAi = $openAi;
        $this->airportData = $airportData;
    }

    public function index(Request $request)
    {
        $verifyToken = 'helloToken'; // Replace with your verify token
    
        if ($this->isVerificationRequest($request, $verifyToken)) {
            return response($request->input('hub_challenge'), 200);
        }
    
        Log::info("Facebook Send:", $request->all());
    
        $defaultPhoneNumberId = env('phoneNumberId');
        $defaultAccessToken = env('WhatsappToken');
        $requestPhoneNumberId = null;
    
        foreach ($request->input('entry', []) as $entryItem) {
            // Extract phone_number_id from request if available
            $requestPhoneNumberId = $entryItem['changes'][0]['value']['metadata']['phone_number_id'] ?? null;
    
            if ($requestPhoneNumberId) {
                Log::info("Extracted phone_number_id:", ['phone_number_id' => $requestPhoneNumberId]);
            }
    
            // Set phoneNumberId and accessToken based on the phone_number_id in the request
            [$phoneNumberId, $accessToken] = $this->getCredentialsByPhoneNumberId($requestPhoneNumberId, $defaultPhoneNumberId, $defaultAccessToken);
    
            // Process the entry
            $this->processEntry($entryItem, $accessToken, $phoneNumberId);
        }
    
        return response('EVENT_RECEIVED', 200);
    }
    
    /**
     * Get the credentials based on phone_number_id.
     */
    private function getCredentialsByPhoneNumberId($phoneNumberId, $defaultPhoneNumberId, $defaultAccessToken)
    {
        switch ($phoneNumberId) {
            case '401755166354530':
                return [$phoneNumberId, env('WhatsappToken')];
            case '458131194039439':
                return [$phoneNumberId, env('RestaurantToken')];
            default:
                return [$defaultPhoneNumberId, $defaultAccessToken];
        }
    }

    private function isVerificationRequest(Request $request, $verifyToken)
    {
        return $request->input('hub_mode') === 'subscribe' && $request->input('hub_verify_token') === $verifyToken;
    }

    private function processEntry($entryItem, $accessToken, $phoneNumberId)
    {
        foreach ($entryItem['changes'] ?? [] as $change) {
            $this->processChange($change['value'] ?? [], $accessToken, $phoneNumberId);
        }
    }

    private function processChange($value, $accessToken, $phoneNumberId)
    {
        if (!isset($value['messages'])) {
            Log::info("No messages found in the change. Skipping response.");
            return;
        }
    
        $contacts = $value['contacts'][0] ?? [];
        $messages = $value['messages'][0] ?? [];
    
        $wa_id = $contacts['wa_id'] ?? 'Unknown';
        $name = $contacts['profile']['name'] ?? 'Unknown';
        $message_text = $messages['text']['body'] ?? 'No message';
    
        $this->logMessage($wa_id, $name, $message_text);
    
        $data = $this->airportData->getData();
        $ai_response = $this->openAi->getResponse($message_text, $data);

        // Log the chat information
        $this->logChat($wa_id, $name, $message_text, $ai_response);
    
        $this->sendReply($wa_id, $ai_response, $accessToken, $phoneNumberId);
    }

    private function logMessage($wa_id, $name, $message_text)
    {
        Log::info("WhatsApp Message Received:", [
            'wa_id' => $wa_id,
            'name' => $name,
            'message' => $message_text,
        ]);
    }

    private function sendReply($wa_id, $responseMessage, $accessToken, $phoneNumberId)
    {
        $response = Http::withToken($accessToken)->post("https://graph.facebook.com/v16.0/$phoneNumberId/messages", [
            'messaging_product' => 'whatsapp',
            'to' => $wa_id,
            'type' => 'text',
            'text' => [
                'body' => $responseMessage,
            ],
        ]);

        Log::info("WhatsApp API Response:", $response->json());
    }

    private function logChat($wa_id, $name, $message_text, $responseMessage)
    {
        // Find or create the traveler
        $traveler = Traveler::firstOrCreate(
            ['phone' => $wa_id],
            ['name' => $name]
        );

        // Log the chat interaction
        Chat::create([
            'traveler_id' => $traveler->id,
            'question' => $message_text,
            'answer' => $responseMessage,
        ]);

        Log::info("Chat logged for traveler:", [
            'traveler_id' => $traveler->id,
            'question' => $message_text,
            'answer' => $responseMessage,
        ]);
    }
}