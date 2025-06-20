<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\BotFactory;
use App\Services\BotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsappController extends Controller
{
    protected $botFactory;

    protected $botService;

    public function __construct(BotFactory $botFactory, BotService $botService)
    {
        $this->botFactory = $botFactory;
        $this->botService = $botService;
    }

    public function index(Request $request)
    {
        $verifyToken = 'helloToken'; // Replace with your verify token

        // Verify the token for the webhook subscription
        if ($this->isVerificationRequest($request, $verifyToken)) {
            return response($request->input('hub_challenge'), 200);
        }

        // Log the incoming request for debugging purposes
        Log::info('Facebook Send:', $request->all());

        // Loop through each entry in the request
        foreach ($request->input('entry', []) as $entryItem) {
            // Extract phone_number_id from the request if available
            $phoneNumberId = $entryItem['changes'][0]['value']['metadata']['phone_number_id'] ?? null;

            if ($phoneNumberId) {
                Log::info('Extracted phone_number_id:', ['phone_number_id' => $phoneNumberId]);

                // Use BotFactory to get the appropriate bot handler based on the phone_number_id
                try {
                    $botHandler = $this->botFactory->getBotHandler($phoneNumberId);

                    // Handle each conversation change for the specific bot
                    foreach ($entryItem['changes'] ?? [] as $change) {
                        $botHandler->handleConversation($change['value'] ?? [], $phoneNumberId);
                    }
                } catch (\Exception $e) {
                    Log::error("Error handling conversation for phone_number_id $phoneNumberId:", ['error' => $e->getMessage()]);
                }
            }
        }

        return response('EVENT_RECEIVED', 200);
    }

    /**
     * Check if the request is a verification request for the webhook subscription.
     */
    private function isVerificationRequest(Request $request, $verifyToken)
    {
        return $request->input('hub_mode') === 'subscribe' && $request->input('hub_verify_token') === $verifyToken;
    }
}
