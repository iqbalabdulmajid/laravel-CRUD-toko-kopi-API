<?php


use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/orders', [OrderController::class, 'getOrders']);
Route::post('/orders', [OrderController::class, 'store']);
Route::put('/orders', [OrderController::class, 'update']);
Route::get('/products', [OrderController::class, 'getProducts']);
Route::delete('/orders', [OrderController::class, 'destroy']);
