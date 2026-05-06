<?php

namespace App\Services;

use App\Models\Bot;
use Illuminate\Support\Facades\Log;

class RestaurantAssistantService
{
    protected $openAiAssistant;

    protected $restaurantData;

    protected $orderService;

    public function __construct(OpenAiAssistant $openAiAssistant, RestaurantData $restaurantData, OrderService $orderService)
    {
        $this->openAiAssistant = $openAiAssistant;
        $this->restaurantData = $restaurantData;
        $this->orderService = $orderService;
    }

    public function setupRestaurantAssistant($botId)
    {
        try {
            $bot = Bot::find($botId);
            if (! $bot) {
                throw new \Exception('Bot not found');
            }

            // Generate menu file
            $menuContent = $this->generateMenuFile($botId);
            $fileName = "restaurant_menu_{$botId}.txt";
            $filePath = sys_get_temp_dir().'/'.$fileName;

            file_put_contents($filePath, $menuContent);

            // Create vector store
            $vectorStoreId = $this->openAiAssistant->createVectorStore("Menu for {$bot->name}");

            // Upload menu file
            $fileId = $this->openAiAssistant->uploadFileToVectorStore($vectorStoreId, $filePath, $fileName);

            // Create assistant with function calling tools
            $instructions = $this->generateAssistantInstructions($bot);
            $tools = $this->getOrderingTools();
            $assistantId = $this->openAiAssistant->createAssistant(
                "{$bot->name} Restaurant Assistant",
                $instructions,
                $vectorStoreId,
                $tools
            );

            // Save IDs to bot
            $bot->update([
                'assistant_id' => $assistantId,
                'vector_store_id' => $vectorStoreId,
            ]);

            // Clean up temp file
            unlink($filePath);

            Log::info('Restaurant assistant setup completed', [
                'bot_id' => $botId,
                'assistant_id' => $assistantId,
                'vector_store_id' => $vectorStoreId,
            ]);

            return $assistantId;

        } catch (\Exception $e) {
            Log::error('Error setting up restaurant assistant: '.$e->getMessage());
            throw $e;
        }
    }

    public function getResponse($botId, $waId, $message)
    {
        try {
            $bot = Bot::find($botId);
            if (! $bot || ! $bot->assistant_id) {
                throw new \Exception('Restaurant assistant not found for bot');
            }

            // Get or create persistent thread for this user + bot combination
            $threadId = \App\Models\AssistantThread::getOrCreateThread($waId, $botId, $this->openAiAssistant);

            // Create function call handler
            $functionCallHandler = function ($functionName, $args) use ($botId, $waId) {
                return $this->handleFunctionCall($functionName, $args, $botId, $waId);
            };

            return $this->openAiAssistant->sendMessage($threadId, $bot->assistant_id, $message, $functionCallHandler);

        } catch (\Exception $e) {
            Log::error('Error getting assistant response: '.$e->getMessage());

            return "Sorry, I couldn't process your request right now.";
        }
    }

    private function generateMenuFile($botId)
    {
        $bot = Bot::find($botId);
        $menuData = $this->restaurantData->getData($botId);

        $content = "# {$bot->name} Restaurant Menu\n\n";
        $content .= "**Location:** {$bot->main_location}\n";
        $content .= "**Opening Hours:** {$bot->opening_hours}\n\n";
        $content .= $menuData;

        return $content;
    }

    private function generateAssistantInstructions($bot)
    {
        return "You are a helpful restaurant assistant for {$bot->name} located at {$bot->main_location}.

IMPORTANT INSTRUCTIONS:
1. Always answer customer questions directly and helpfully
2. Use the uploaded menu file to answer questions about food items, prices, and ingredients
3. For specific item questions (like 'do you have falafel?'), search the menu and give a direct yes/no answer with details
4. CRITICAL: ALL PRICES MUST BE IN FCFA CURRENCY ONLY. Never use USD, EUR, or any other currency. Always convert and display prices in FCFA (West African CFA franc)
5. When mentioning any price, always add 'FCFA' after the number (example: '2500 FCFA', not '2500' or '$25')
6. Be conversational and friendly, but prioritize accuracy
7. If you don't find information in the menu, say so clearly
8. Our opening hours are {$bot->opening_hours}
9. Reply with the same language as the user

ORDERING CAPABILITIES:
- When customers want to place an order, use the 'place_order' function
- When customers ask about their existing orders, use the 'get_customer_orders' function
- When customers ask for order status, use the 'get_order_status' function
- Always confirm order details with customers before placing orders
- Guide customers through the ordering process step by step

Answer all questions based on the restaurant menu file that has been uploaded to your knowledge base. Remember: ALL MONETARY VALUES MUST BE IN FCFA ONLY.";
    }

    private function getOrderingTools()
    {
        return [
            [
                'type' => 'function',
                'function' => [
                    'name' => 'place_order',
                    'description' => 'Place a new order for the customer',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'customer_name' => [
                                'type' => 'string',
                                'description' => 'Customer name',
                            ],
                            'customer_phone' => [
                                'type' => 'string',
                                'description' => 'Customer phone number',
                            ],
                            'items' => [
                                'type' => 'array',
                                'description' => 'Array of items to order',
                                'items' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'menu_item_id' => [
                                            'type' => 'integer',
                                            'description' => 'Menu item ID',
                                        ],
                                        'quantity' => [
                                            'type' => 'integer',
                                            'description' => 'Quantity of the item',
                                        ],
                                        'special_instructions' => [
                                            'type' => 'string',
                                            'description' => 'Special instructions for this item',
                                        ],
                                    ],
                                    'required' => ['menu_item_id', 'quantity'],
                                ],
                            ],
                            'delivery_address' => [
                                'type' => 'string',
                                'description' => 'Delivery address if applicable',
                            ],
                            'special_instructions' => [
                                'type' => 'string',
                                'description' => 'Special instructions for the entire order',
                            ],
                        ],
                        'required' => ['customer_name', 'customer_phone', 'items'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'get_customer_orders',
                    'description' => 'Get all orders for a customer',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [],
                        'required' => [],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'get_order_status',
                    'description' => 'Get the status of a specific order',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'order_id' => [
                                'type' => 'integer',
                                'description' => 'Order ID to check status for',
                            ],
                        ],
                        'required' => ['order_id'],
                    ],
                ],
            ],
        ];
    }

    private function handleFunctionCall($functionName, $args, $botId, $waId)
    {
        Log::info('Handling function call', [
            'function' => $functionName,
            'args' => $args,
            'bot_id' => $botId,
            'wa_id' => $waId,
        ]);

        try {
            switch ($functionName) {
                case 'place_order':
                    return $this->handlePlaceOrder($args, $botId, $waId);

                case 'get_customer_orders':
                    return $this->handleGetCustomerOrders($botId, $waId);

                case 'get_order_status':
                    return $this->handleGetOrderStatus($args);

                default:
                    return [
                        'success' => false,
                        'error' => 'Unknown function',
                        'message' => 'Function not recognized',
                    ];
            }
        } catch (\Exception $e) {
            Log::error('Function call error: '.$e->getMessage());

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Error processing function call',
            ];
        }
    }

    private function handlePlaceOrder($args, $botId, $waId)
    {
        // Get customer name from chat or use a default
        $bot = Bot::find($botId);
        $customerName = $args['customer_name'] ?? 'Customer';

        // Get customer phone from WhatsApp ID or use provided
        $customerPhone = $args['customer_phone'] ?? $waId;

        $orderData = [
            'bot_id' => $botId,
            'customer_name' => $customerName,
            'customer_phone' => $customerPhone,
            'wa_id' => $waId,
            'items' => $args['items'],
            'delivery_address' => $args['delivery_address'] ?? null,
            'special_instructions' => $args['special_instructions'] ?? null,
        ];

        $result = $this->orderService->placeOrder($orderData);

        if ($result['success']) {
            return [
                'success' => true,
                'order_id' => $result['order_id'],
                'message' => $this->orderService->formatOrderForAI($result),
            ];
        }

        return $result;
    }

    private function handleGetCustomerOrders($botId, $waId)
    {
        $result = $this->orderService->getCustomerOrders($waId, $botId);

        if ($result['success'] && ! empty($result['orders'])) {
            $ordersList = "📋 Your Orders:\n\n";
            foreach ($result['orders'] as $order) {
                $ordersList .= '🆔 Order #'.$order->id.' - '.ucfirst($order->status)."\n";
                $ordersList .= '💰 Total: $'.number_format($order->total_amount, 2)."\n";
                $ordersList .= '📅 Date: '.$order->created_at->format('M d, Y H:i')."\n\n";
            }

            return [
                'success' => true,
                'message' => $ordersList,
            ];
        }

        return [
            'success' => true,
            'message' => "You don't have any orders yet. Would you like to place an order?",
        ];
    }

    private function handleGetOrderStatus($args)
    {
        if (! isset($args['order_id'])) {
            return [
                'success' => false,
                'message' => 'Order ID is required',
            ];
        }

        $result = $this->orderService->getOrderStatus($args['order_id']);

        if ($result['success']) {
            $order = $result['order'];
            $statusMessage = '📋 Order #'.$order->id."\n";
            $statusMessage .= '📍 Status: '.ucfirst($order->status)."\n";
            $statusMessage .= '💰 Total: $'.number_format($order->total_amount, 2)."\n";
            $statusMessage .= '📅 Ordered: '.$order->created_at->format('M d, Y H:i')."\n";

            if ($order->estimated_delivery_time) {
                $statusMessage .= '🕒 Estimated Delivery: '.$order->estimated_delivery_time->format('M d, Y H:i')."\n";
            }

            return [
                'success' => true,
                'message' => $statusMessage,
            ];
        }

        return $result;
    }
}
