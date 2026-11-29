<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SePayWebhookController;

Route::post('/webhooks/sepay', [
    SePayWebhookController::class,
    'nhanWebhook',
])->name('api.webhooks.sepay');