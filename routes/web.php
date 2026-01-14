<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/admin/orders', [OrderController::class, 'index']);
Route::get('/api/orders', [OrderController::class, 'getOrders']);
Route::post('/api/orders', [OrderController::class, 'store']);
Route::get('/admin/orders/create', [OrderController::class, 'create']);
