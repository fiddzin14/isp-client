<?php

use App\Http\Controllers\Frontend\PushSubscriptionController;
use Illuminate\Support\Facades\Route;

if (config('main.use_notifications')) {
    Route::group(['prefix' => 'webpush', 'as' => 'webpush.'], function () {
        Route::post('subscribe', [PushSubscriptionController::class, 'update'])->name('subscribe');
        Route::post('unsubscribe', [PushSubscriptionController::class, 'destroy'])->name('unsubscribe');
    });
}
