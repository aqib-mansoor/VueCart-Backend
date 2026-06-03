<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // 1. GET /api/cart (Get Cart Items & Totals)
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        // Fetch cart items along with product information
        $cartItems = CartItem::with('product')->where('user_id', $userId)->get();

        $cartTotal = 0;
        $formattedItems = [];

        foreach ($cartItems as $item) {
            $itemTotal = $item->product->price * $item->quantity;
            $cartTotal += $itemTotal;

            $formattedItems[] = [
                'cart_item_id' => $item->id,
                'product_id'   => $item->product_id,
                'name'         => $item->product->name,
                'price'        => $item->product->price,
                'quantity'     => $item->quantity,
                'total_price'  => $itemTotal,
            ];
        }

        return response()->json([
            'error' => false,
            'message' => 'showing all cart items',
            'records' => [
                'cart'   => $formattedItems,
                'meta'   => [
                    'total_items' => $cartItems->sum('quantity'),
                    'grand_total' => $cartTotal,
                ]
            ]
        ], 200);
    }

    // 2. POST /api/cart (Add to Cart)
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $userId = $request->user()->id;
        $productId = $request->product_id;
        $quantity = $request->quantity;

        // Check if the item already exists in the user's cart
        $cartItem = CartItem::where('user_id', $userId)
                            ->where('product_id', $productId)
                            ->first();

        if ($cartItem) {
            // Increment quantity if it already exists
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            // Create a brand new cart record
            $cartItem = CartItem::create([
                'user_id'    => $userId,
                'product_id' => $productId,
                'quantity'   => $quantity,
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Product added to cart successfully',
            'data'    => $cartItem
        ], 201);
    }

    // 3. PUT /api/cart/{cart_item_id} (Update Quantity)
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $userId = $request->user()->id;
        $cartItem = CartItem::where('id', $id)->where('user_id', $userId)->first();

        if (!$cartItem) {
            return response()->json(['status' => 'error', 'message' => 'Cart item not found'], 404);
        }

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Cart quantity updated successfully',
            'data'    => $cartItem
        ], 200);
    }

    // 4. DELETE /api/cart/{cart_item_id} (Remove Item)
    public function destroy(Request $request, $id)
    {
        $userId = $request->user()->id;
        $cartItem = CartItem::where('id', $id)->where('user_id', $userId)->first();

        if (!$cartItem) {
            return response()->json(['status' => 'error', 'message' => 'Cart item not found'], 404);
        }

        $cartItem->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Item removed from cart'
        ], 200);
    }

    // 5. DELETE /api/cart (Clear Cart)
    public function clear(Request $request)
    {
        $userId = $request->user()->id;
        CartItem::where('user_id', $userId)->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Cart cleared completely'
        ], 200);
    }
}