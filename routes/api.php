<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\FavoriteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
|*/

// Public authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Public product routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::get('/products/{product_id}/reviews', [ReviewController::class, 'index']);

// Public category routes
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    //Logout
    Route::post('/logout', [AuthController::class, 'logout']);
    // Protected product mutations
    Route::post('/products', [ProductController::class, 'store']);
    Route::match(['put', 'patch'], '/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    // Protected category mutations
    Route::post('/categories', [CategoryController::class, 'store']);

    // Protected cart mutations
    Route::get('/cart', [CartController::class, 'index']);       // Get entire cart
    Route::post('/cart', [CartController::class, 'store']);      // Add item to cart
    Route::put('/cart/{id}', [CartController::class, 'update']); // Update item quantity
    Route::delete('/cart/clear', [CartController::class, 'clear']); // Clear full cart (Put this BEFORE route parameters)
    Route::delete('/cart/{id}', [CartController::class, 'destroy']); // Delete specific item

    // Customer Order mutations
    Route::post('/orders', [OrderController::class, 'store']);       // Place Order
    Route::get('/orders', [OrderController::class, 'index']);        // Order History
    Route::get('/orders/{id}', [OrderController::class, 'show']);    // Order Details
    Route::put('/orders/{id}/cancel', [OrderController::class, 'cancel']); // Cancel Order

    // Admin Order mutations
    Route::put('/admin/orders/{id}/status', [OrderController::class, 'updateStatus']); // Update Order Status (Admin)

    // Protected Profile mutations
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // Protected Address mutations
    Route::get('/addresses', [AddressController::class, 'index']);
    Route::post('/addresses', [AddressController::class, 'store']);

    // Protected Review mutations
    Route::post('/products/{product_id}/reviews', [ReviewController::class, 'store']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

    // Protected Favorite mutations
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{product_id}', [FavoriteController::class, 'destroy']);
});
