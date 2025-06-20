<?php

namespace App\Services;

use App\Models\Bot;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Exception;
use Log;

class OrderService
{
    public function placeOrder($orderData)
    {
        try {
            Log::info('Placing order with data: '.json_encode($orderData));

            // Validate required fields
            $requiredFields = ['bot_id', 'customer_name', 'customer_phone', 'wa_id', 'items'];
            foreach ($requiredFields as $field) {
                if (! isset($orderData[$field]) || empty($orderData[$field])) {
                    throw new Exception("Missing required field: $field");
                }
            }

            // Validate bot exists
            $bot = Bot::find($orderData['bot_id']);
            if (! $bot) {
                throw new Exception('Bot not found');
            }

            // Calculate total amount
            $totalAmount = 0;
            $validatedItems = [];

            foreach ($orderData['items'] as $item) {
                if (! isset($item['menu_item_id']) || ! isset($item['quantity'])) {
                    throw new Exception('Invalid item data - menu_item_id and quantity required');
                }

                $menuItem = MenuItem::find($item['menu_item_id']);
                if (! $menuItem) {
                    throw new Exception('Menu item not found: '.$item['menu_item_id']);
                }

                $quantity = (int) $item['quantity'];
                if ($quantity <= 0) {
                    throw new Exception('Invalid quantity for item: '.$menuItem->name);
                }

                $unitPrice = $menuItem->price;
                $itemTotal = $unitPrice * $quantity;
                $totalAmount += $itemTotal;

                $validatedItems[] = [
                    'menu_item_id' => $menuItem->id,
                    'menu_item' => $menuItem,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $itemTotal,
                    'special_instructions' => $item['special_instructions'] ?? null,
                ];
            }

            // Create the order
            $order = Order::create([
                'bot_id' => $orderData['bot_id'],
                'customer_name' => $orderData['customer_name'],
                'customer_phone' => $orderData['customer_phone'],
                'wa_id' => $orderData['wa_id'],
                'total_amount' => $totalAmount,
                'delivery_address' => $orderData['delivery_address'] ?? null,
                'special_instructions' => $orderData['special_instructions'] ?? null,
                'status' => 'pending',
            ]);

            // Create order items
            foreach ($validatedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item['menu_item_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['total_price'],
                    'special_instructions' => $item['special_instructions'],
                ]);
            }

            // Load the complete order with relationships
            $order->load(['orderItems.menuItem', 'bot']);

            Log::info('Order placed successfully: '.$order->id);

            return [
                'success' => true,
                'order_id' => $order->id,
                'order' => $order,
                'message' => 'Order placed successfully! Your order ID is #'.$order->id,
            ];

        } catch (Exception $e) {
            Log::error('Failed to place order: '.$e->getMessage());

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to place order: '.$e->getMessage(),
            ];
        }
    }

    public function getOrderStatus($orderId)
    {
        $order = Order::with(['orderItems.menuItem', 'bot'])->find($orderId);

        if (! $order) {
            return [
                'success' => false,
                'error' => 'Order not found',
                'message' => 'Order not found',
            ];
        }

        return [
            'success' => true,
            'order' => $order,
            'message' => "Order #$orderId status: ".ucfirst($order->status),
        ];
    }

    public function updateOrderStatus($orderId, $status)
    {
        $validStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'delivered', 'cancelled'];

        if (! in_array($status, $validStatuses)) {
            return [
                'success' => false,
                'error' => 'Invalid status',
                'message' => 'Invalid order status',
            ];
        }

        $order = Order::find($orderId);

        if (! $order) {
            return [
                'success' => false,
                'error' => 'Order not found',
                'message' => 'Order not found',
            ];
        }

        $order->update(['status' => $status]);

        return [
            'success' => true,
            'order' => $order,
            'message' => "Order #$orderId status updated to: ".ucfirst($status),
        ];
    }

    public function getCustomerOrders($waId, $botId = null)
    {
        $query = Order::with(['orderItems.menuItem', 'bot'])
            ->where('wa_id', $waId);

        if ($botId) {
            $query->where('bot_id', $botId);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        return [
            'success' => true,
            'orders' => $orders,
            'message' => 'Orders retrieved successfully',
        ];
    }

    public function formatOrderForAI($orderData)
    {
        if (! $orderData['success']) {
            return $orderData['message'];
        }

        $order = $orderData['order'];
        $response = "✅ Order Confirmed!\n\n";
        $response .= '📋 Order ID: #'.$order->id."\n";
        $response .= '👤 Customer: '.$order->customer_name."\n";
        $response .= '📱 Phone: '.$order->customer_phone."\n";
        $response .= '📍 Status: '.ucfirst($order->status)."\n\n";

        $response .= "🍽️ Order Items:\n";
        foreach ($order->orderItems as $item) {
            $response .= '• '.$item->menuItem->name.' x'.$item->quantity.' - $'.number_format($item->total_price, 2)."\n";
            if ($item->special_instructions) {
                $response .= '  ➡️ '.$item->special_instructions."\n";
            }
        }

        $response .= "\n💰 Total: $".number_format($order->total_amount, 2);

        if ($order->delivery_address) {
            $response .= "\n📍 Delivery: ".$order->delivery_address;
        }

        if ($order->special_instructions) {
            $response .= "\n📝 Instructions: ".$order->special_instructions;
        }

        return $response;
    }
}
