<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Log;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function placeOrder(Request $request)
    {
        try {
            $orderData = $request->validate([
                'bot_id' => 'required|integer|exists:bots,id',
                'customer_name' => 'required|string|max:255',
                'customer_phone' => 'required|string|max:20',
                'wa_id' => 'required|string|max:50',
                'items' => 'required|array|min:1',
                'items.*.menu_item_id' => 'required|integer|exists:menu_items,id',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.special_instructions' => 'nullable|string',
                'delivery_address' => 'nullable|string',
                'special_instructions' => 'nullable|string',
            ]);

            $result = $this->orderService->placeOrder($orderData);

            return response()->json($result, $result['success'] ? 201 : 400);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'details' => $e->errors(),
                'message' => 'Please check your order details and try again',
            ], 422);
        } catch (\Exception $e) {
            Log::error('Order placement error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'error' => 'Internal server error',
                'message' => 'Failed to place order. Please try again later.',
            ], 500);
        }
    }

    public function getOrderStatus($orderId)
    {
        $result = $this->orderService->getOrderStatus($orderId);

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    public function updateOrderStatus(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|string|in:pending,confirmed,preparing,ready,delivered,cancelled',
        ]);

        $result = $this->orderService->updateOrderStatus($orderId, $request->status);

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    public function getCustomerOrders(Request $request)
    {
        $request->validate([
            'wa_id' => 'required|string',
            'bot_id' => 'nullable|integer|exists:bots,id',
        ]);

        $result = $this->orderService->getCustomerOrders($request->wa_id, $request->bot_id);

        return response()->json($result);
    }

    public function getBotOrders($botId)
    {
        try {
            $orders = \App\Models\Order::with(['orderItems.menuItem'])
                ->where('bot_id', $botId)
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            return response()->json([
                'success' => true,
                'orders' => $orders,
                'message' => 'Orders retrieved successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch bot orders: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch orders',
                'message' => 'Unable to retrieve orders at this time',
            ], 500);
        }
    }
}
