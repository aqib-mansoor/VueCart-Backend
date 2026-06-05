<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    /**
     * Display a listing of reviews for a specific product.
     */
    public function index($productId)
    {
        $product = Product::find($productId);

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Product not found'
            ], 404);
        }

        $reviews = Review::with('user:id,name')
            ->where('product_id', $productId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($review) {
                // Hide user info for anonymous reviews — privacy enforced server-side
                if ($review->is_anonymous) {
                    $review->setRelation('user', null);
                }
                return $review;
            });

        return $this->sendResponse($reviews, 'showing product reviews');
    }

    /**
     * Store a new review for a specific product.
     */
    public function store(Request $request, $productId)
    {
        $product = Product::find($productId);

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Product not found'
            ], 404);
        }

        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'order_item_id' => 'required|integer|exists:order_items,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Verify that the order item belongs to the authenticated user's order and matches the product
        $orderItem = \App\Models\OrderItem::with('order')->find($request->order_item_id);
        if (!$orderItem || !$orderItem->order || $orderItem->order->user_id !== $user->id || (int)$orderItem->product_id !== (int)$productId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid order item reference for this product review.'
            ], 400);
        }

        // Check if user already reviewed this specific order item purchase
        $existingReview = Review::where('order_item_id', $request->order_item_id)->first();

        if ($existingReview) {
            return response()->json([
                'status' => 'error',
                'message' => 'You have already left a review for this purchase.'
            ], 400);
        }

        $review = Review::create([
            'user_id'      => $user->id,
            'product_id'   => $productId,
            'order_item_id'=> $request->order_item_id,
            'rating'       => $request->rating,
            'comment'      => $request->comment,
            'is_anonymous' => (bool) $request->input('is_anonymous', false),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Review added successfully',
            'review' => $review->load('user:id,name')
        ], 201);
    }

    /**
     * Remove the specified review.
     */
    public function destroy(Request $request, $id)
    {
        $review = Review::find($id);

        if (!$review) {
            return response()->json([
                'status' => 'error',
                'message' => 'Review not found'
            ], 404);
        }

        // Check ownership
        if ($review->user_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are not authorized to delete this review.'
            ], 403);
        }

        $review->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Review deleted successfully'
        ], 200);
    }
}
