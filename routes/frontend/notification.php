<?php

use App\Http\Controllers\Frontend\NotificationController;
use Illuminate\Support\Facades\Route;

if (config('main.use_notifications')) {
    Route::group(['prefix' => 'user/notification', 'as' => 'notification.'], function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/', [NotificationController::class, 'get'])->name('data');
        Route::post('/tb-data', [NotificationController::class, 'toolbarData'])->name('tbdata');
        Route::post('mark', [NotificationController::class, 'markAsRead'])->name('mark');
        Route::get('/{id}/mark', [NotificationController::class, 'markAsReadGet'])->name('mark-get');
        Route::post('delete', [NotificationController::class, 'delete'])->name('delete');
        Route::delete('/{id}/destroy', [NotificationController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [NotificationController::class, 'show'])->name('show');
    });
}
