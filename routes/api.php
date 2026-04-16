<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All routes here are prefixed with /api automatically.
| Public routes (no auth) are defined first.
| Protected routes use Sanctum's token guard.
|
*/

// ── Public ───────────────────────────────────────────────────────────────────
Route::post('register',  [AuthController::class, 'register']);
Route::post('login',     [AuthController::class, 'login']);

// ── Protected (requires valid Sanctum token) ─────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me',      [AuthController::class, 'me']);

    // Category Management
    Route::apiResource('categories', CategoryController::class);

    // Product Management
    Route::apiResource('products', ProductController::class)->only(['index', 'store']);

    // Order Management
    Route::apiResource('orders', OrderController::class)->only(['index', 'show', 'store']);

});
