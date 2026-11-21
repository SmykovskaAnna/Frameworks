<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware(['jwt'])->group(function () {
    Route::get('/products', [ProductController::class, 'getProducts']);
    Route::get('/products/{id}', [ProductController::class, 'getProductItem']);
    Route::middleware('role:Manager')->group(function () {
        Route::post('/products', [ProductController::class, 'createProject']);
        Route::put('/products/{id}', [ProductController::class, 'updateProduct']);
    });
    Route::delete('/products/{id}', [ProductController::class, 'deleteProduct'])->middleware('role:Admin');
});
