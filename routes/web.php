<?php

use App\Http\Controllers\StripeController;
use App\Http\Controllers\StripeWebhooksController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/payment', [StripeController::class, 'payment']);
Route::post('/create_stripe_product', [StripeController::class, 'create_stripe_product']);
Route::post('/subscription', [StripeController::class, 'subscription']);
Route::post('/setup', [StripeController::class, 'setup']);


Route::any('stripe/webhook', [StripeWebhooksController::class, 'handle']);
    
