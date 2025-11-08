<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua route API kamu didaftarkan di sini.
| File ini otomatis memiliki prefix "api", jadi URL-nya akan menjadi:
| http://127.0.0.1:8000/api/...
|--------------------------------------------------------------------------
*/

// 🔸 Route bawaan Sanctum: cek user login
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// 🔹 AUTH ROUTES
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 🔹 TRANSACTION ROUTES
// 👉 Public: checkout tanpa harus login
Route::post('/checkout', [TransactionController::class, 'store']);
Route::post('/transactions', [TransactionController::class, 'store']);

// 👉 Admin: melihat daftar semua transaksi
Route::get('/transactions', [TransactionController::class, 'index']);

// 🔹 PRODUCT & CATEGORY ROUTES — hanya untuk user login
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('products', ProductController::class);
    Route::apiResource('categories', CategoryController::class);
    Route::get('/user', [AuthController::class, 'profile']);
});
