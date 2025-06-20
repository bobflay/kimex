<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class OpenAiAssistant
{
    protected $client;

    protected $apiKey;

    protected $baseUrl = 'https://api.openai.com/v1';

    public function __construct()
    {
        $this->apiKey = env('OPEN_AI_TOKEN');
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'Authorization' => 'Bearer '.$this->apiKey,
                'Content-Type' => 'application/json',
                'OpenAI-Beta' => 'assistants=v2',
            ],
            'timeout' => 30,
        ]);
    }

    public function createVectorStore($name = 'Restaurant Menu Knowledge Base')
    {
        try {
            $response = $this->client->post('/v1/vector_stores', [
                'json' => [
                    'name' => $name,
                    'expires_after' => [
                        'anchor' => 'last_active_at',
                        'days' => 7,
                    ],
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            Log::info('Vector Store Created', ['vector_store_id' => $data['id']]);

            return $data['id'];
        } catch (\Exception $e) {
            Log::error('Error creating vector store: '.$e->getMessage());
            throw $e;
        }
    }

    public function uploadFileToVectorStore($vectorStoreId, $filePath, $fileName)
    {
        try {
            // First upload the file
            $response = $this->client->post('/v1/files', [
                'multipart' => [
                    [
                        'name' => 'file',
                        'contents' => fopen($filePath, 'r'),
                        'filename' => $fileName,
                    ],
                    [
                        'name' => 'purpose',
                        'contents' => 'assistants',
                    ],
                ],
                'headers' => [
                    'Authorization' => 'Bearer '.$this->apiKey,
                    'OpenAI-Beta' => 'assistants=v2',
                ],
            ]);

            $fileData = json_decode($response->getBody(), true);
            $fileId = $fileData['id'];

            // Add file to vector store
            $response = $this->client->post("/v1/vector_stores/{$vectorStoreId}/files", [
                'json' => [
                    'file_id' => $fileId,
                ],
            ]);

            Log::info('File uploaded to vector store', [
                'file_id' => $fileId,
                'vector_store_id' => $vectorStoreId,
            ]);

            return $fileId;
        } catch (\Exception $e) {
            Log::error('Error uploading file to vector store: '.$e->getMessage());
            throw $e;
        }
    }

    public function createAssistant($name, $instructions, $vectorStoreId, $tools = null)
    {
        try {
            $defaultTools = [
                ['type' => 'file_search'],
            ];

            if ($tools) {
                $defaultTools = array_merge($defaultTools, $tools);
            }

            $response = $this->client->post('/v1/assistants', [
                'json' => [
                    'name' => $name,
                    'instructions' => $instructions,
                    'model' => 'gpt-4o-mini',
                    'tools' => $defaultTools,
                    'tool_resources' => [
                        'file_search' => [
                            'vector_store_ids' => [$vectorStoreId],
                        ],
                    ],
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            Log::info('Assistant Created', ['assistant_id' => $data['id']]);

            return $data['id'];
        } catch (\Exception $e) {
            Log::error('Error creating assistant: '.$e->getMessage());
            throw $e;
        }
    }

    public function createThread()
    {
        try {
            $response = $this->client->post('/v1/threads', [
                'json' => [],
            ]);

            $data = json_decode($response->getBody(), true);

            return $data['id'];
        } catch (\Exception $e) {
            Log::error('Error creating thread: '.$e->getMessage());
            throw $e;
        }
    }

    public function sendMessage($threadId, $assistantId, $message, $functionCallHandler = null)
    {
        try {
            // Add message to thread
            $this->client->post("/v1/threads/{$threadId}/messages", [
                'json' => [
                    'role' => 'user',
                    'content' => $message,
                ],
            ]);

            // Run the assistant
            $response = $this->client->post("/v1/threads/{$threadId}/runs", [
                'json' => [
                    'assistant_id' => $assistantId,
                ],
            ]);

            $runData = json_decode($response->getBody(), true);
            $runId = $runData['id'];

            // Wait for completion and handle function calls
            $maxAttempts = 30;
            $attempts = 0;

            do {
                sleep(1);
                $response = $this->client->get("/v1/threads/{$threadId}/runs/{$runId}");
                $runStatus = json_decode($response->getBody(), true);
                $attempts++;

                // Handle function calls
                if ($runStatus['status'] === 'requires_action' && $functionCallHandler) {
                    $toolCalls = $runStatus['required_action']['submit_tool_outputs']['tool_calls'];
                    $toolOutputs = [];

                    foreach ($toolCalls as $toolCall) {
                        if ($toolCall['type'] === 'function') {
                            $functionName = $toolCall['function']['name'];
                            $functionArgs = json_decode($toolCall['function']['arguments'], true);

                            Log::info('Function call requested', [
                                'function' => $functionName,
                                'args' => $functionArgs,
                            ]);

                            $result = $functionCallHandler($functionName, $functionArgs);

                            $toolOutputs[] = [
                                'tool_call_id' => $toolCall['id'],
                                'output' => json_encode($result),
                            ];
                        }
                    }

                    // Submit tool outputs
                    if (! empty($toolOutputs)) {
                        $this->client->post("/v1/threads/{$threadId}/runs/{$runId}/submit_tool_outputs", [
                            'json' => [
                                'tool_outputs' => $toolOutputs,
                            ],
                        ]);
                    }
                }
            } while (in_array($runStatus['status'], ['in_progress', 'requires_action']) && $attempts < $maxAttempts);

            if ($runStatus['status'] === 'completed') {
                // Get messages
                $response = $this->client->get("/v1/threads/{$threadId}/messages");
                $messages = json_decode($response->getBody(), true);

                // Return the latest assistant message
                foreach ($messages['data'] as $msg) {
                    if ($msg['role'] === 'assistant') {
                        $responseText = $msg['content'][0]['text']['value'];

                        // Try to parse as JSON first, if it fails return as text
                        $jsonData = json_decode($responseText, true);
                        if (json_last_error() === JSON_ERROR_NONE && isset($jsonData['response'])) {
                            return $jsonData['response'];
                        }

                        return $responseText;
                    }
                }
            }

            Log::error('Assistant run failed', ['status' => $runStatus['status']]);

            return "Sorry, I couldn't process your request right now.";

        } catch (\Exception $e) {
            Log::error('Error sending message to assistant: '.$e->getMessage());

            return 'Sorry, there was an error processing your request.';
        }
    }
}
