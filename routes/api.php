<?php

use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\PesananApiController;
use App\Http\Controllers\Api\V1\ProdukApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->group(function () {
    // --- Auth Token Sanctum ---
    Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:login');

    // --- Katalog Produk Publik (daftar & detail) ---
    Route::get('/produk', [ProdukApiController::class, 'index']);
    Route::get('/produk/{produk}', [ProdukApiController::class, 'show']);

    // --- Endpoint Terautentikasi Sanctum ---
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthApiController::class, 'me']);
        Route::post('/logout', [AuthApiController::class, 'logout']);

        // CRUD Produk (khusus Admin)
        Route::middleware('role:admin')->group(function () {
            Route::post('/produk', [ProdukApiController::class, 'store']);
            Route::match(['put', 'patch'], '/produk/{produk}', [ProdukApiController::class, 'update']);
            Route::delete('/produk/{produk}', [ProdukApiController::class, 'destroy']);
        });

        // Pesanan & Aturan Bisnis Checkout
        Route::get('/pesanan', [PesananApiController::class, 'index']);
        Route::get('/pesanan/{pesanan}', [PesananApiController::class, 'show']);
        Route::post('/checkout', [PesananApiController::class, 'checkout'])->middleware('role:pelanggan');
    });
});
