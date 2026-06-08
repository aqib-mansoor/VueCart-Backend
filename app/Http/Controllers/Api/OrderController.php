<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // 1. POST /api/orders (Place Order)
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:500',
        ]);

        $user = $request->user();

        // Get user's cart items
        $cartItems = CartItem::with('product')->where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'Your cart is empty'], 400);
        }

        $grandTotal = 0;
        $orderItemsData = [];

        // 1. Validate ALL stock levels FIRST before touching the database transaction
        foreach ($cartItems as $cartItem) {
            $product = $cartItem->product;

            if (!$product || $product->stock < $cartItem->quantity) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Not enough stock for item: " . ($product ? $product->name : 'Unknown Product') . ". Only " . ($product ? $product->stock : 0) . " remaining."
                ], 400);
            }

            $itemTotal = $product->price * $cartItem->quantity;
            $grandTotal += $itemTotal;

            $orderItemsData[] = [
                'product_id' => $cartItem->product_id,
                'quantity'   => $cartItem->quantity,
                'price'      => $product->price, 
                'product_ref'=> $product 
            ];
        }

        // 2. Safely begin transaction now that we know stock is perfectly fine
        DB::beginTransaction();

        try {
            // Create the Master Order
            $order = Order::create([
                'user_id'          => $user->id,
                'total_amount'     => $grandTotal,
                'shipping_address' => $request->shipping_address,
                'status'           => 'pending',
                'payment_status'   => 'pending', 
            ]);

            // Save order items and reduce product stock inventory
            foreach ($orderItemsData as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price']
                ]);

                // Deduct inventory safely
                $item['product_ref']->decrement('stock', $item['quantity']);
            }

            // Clear the user's shopping cart
            CartItem::where('user_id', $user->id)->delete();

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Order placed successfully!',
                'order'   => $order->load('items.product')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong while processing your order.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // 2. GET /api/orders (Order History)
    public function index(Request $request)
    {
        $user = $request->user();
        $reviewedOrderItemIds = \App\Models\Review::where('user_id', $user->id)
                                                 ->whereNotNull('order_item_id')
                                                 ->pluck('order_item_id')
                                                 ->toArray();

        $orders = Order::with('items.product')
                       ->where('user_id', $user->id)
                       ->orderBy('created_at', 'desc')
                       ->get();

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $item->is_reviewed = in_array($item->id, $reviewedOrderItemIds);
            }
        }

        return $this->sendResponse($orders, 'showing all orders');
    }

    // 3. GET /api/orders/{id} (Order Details)
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $reviewedOrderItemIds = \App\Models\Review::where('user_id', $user->id)
                                                 ->whereNotNull('order_item_id')
                                                 ->pluck('order_item_id')
                                                 ->toArray();

        $order = Order::with('items.product')
                      ->where('id', $id)
                      ->where('user_id', $user->id)
                      ->first();

        if (!$order) {
            return response()->json(['status' => 'error', 'message' => 'Order record not found'], 404);
        }

        foreach ($order->items as $item) {
            $item->is_reviewed = in_array($item->id, $reviewedOrderItemIds);
        }

        return $this->sendResponse($order, 'showing order details');
    }

    // 4. PUT /api/orders/{id}/cancel (Cancel Order)
    public function cancel(Request $request, $id)
    {
        $order = Order::where('id', $id)
                      ->where('user_id', $request->user()->id)
                      ->first();

        if (!$order) {
            return response()->json(['status' => 'error', 'message' => 'Order record not found'], 404);
        }

        if ($order->status !== 'pending') {
            return response()->json([
                'status'  => 'error',
                'message' => "Order cannot be cancelled because it is already marked as: {$order->status}"
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Restore inventory stock levels
            $orderItems = OrderItem::where('order_id', $order->id)->get();
            foreach ($orderItems as $item) {
                Product::where('id', $item->product_id)->increment('stock', $item->quantity);
            }

            $order->update(['status' => 'cancelled']);
            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Order cancelled successfully. Stock inventory restored.'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Failed to process cancellation: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Update order status (Admin side API).
     * If status is updated to 'delivered', payment_status is also updated to 'paid'.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order = Order::find($id);

        if (!$order) {
            return $this->sendError('Order record not found', [], 404);
        }

        $status = $request->status;
        $order->status = $status;

        // If status is updated to delivered, set payment_status to paid
        if ($status === 'delivered') {
            $order->payment_status = 'paid';
        }

        $order->save();

        return $this->sendResponse($order->load('items.product'), "Order status updated to {$status} successfully.");
    }
}