<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentWebhookController;

Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders/{order}', [OrderController::class, 'show']); // binding by uuid
Route::post('/payments/webhook', [PaymentWebhookController::class, 'handle']); // POST from payment provider here
