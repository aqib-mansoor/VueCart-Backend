<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FavoriteController extends Controller
{
    /**
     * Display a listing of favorites for the authenticated user.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        // Fetch favorites with product details
        $favorites = Favorite::with('product')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'error' => false,
            'message' => 'showing all favorites',
            'records' => $favorites
        ], 200);
    }

    /**
     * Add a product to favorites.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $userId = $request->user()->id;
        $productId = $request->product_id;

        // Check if already favorited
        $existingFavorite = Favorite::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existingFavorite) {
            return response()->json([
                'status' => 'success',
                'message' => 'Product is already in favorites',
                'data' => $existingFavorite
            ], 200);
        }

        $favorite = Favorite::create([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Product added to favorites successfully',
            'data' => $favorite->load('product')
        ], 201);
    }

    /**
     * Remove a product from favorites.
     */
    public function destroy(Request $request, $productId)
    {
        $userId = $request->user()->id;

        $favorite = Favorite::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if (!$favorite) {
            return response()->json([
                'status' => 'error',
                'message' => 'Favorite not found'
            ], 404);
        }

        $favorite->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Product removed from favorites successfully'
        ], 200);
    }
}
