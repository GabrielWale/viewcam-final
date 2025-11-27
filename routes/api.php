<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| API Routes (No CSRF Protection)
|--------------------------------------------------------------------------
*/

// Webhook Midtrans
Route::post('/midtrans/webhook', [PaymentController::class, 'webhook']);

// Test webhook
Route::post('/payment/webhook-test', function (Request $request) {
    \Log::info('Webhook Test Received:', $request->all());
    
    return response()->json([
        'status' => 'success',
        'message' => 'Webhook received successfully!',
        'received_data' => $request->all(),
        'timestamp' => now()->toDateTimeString()
    ]);
});