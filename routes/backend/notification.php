<?php

use App\Http\Controllers\Backend\NotificationController;
use Illuminate\Support\Facades\Route;

if (config('main.use_notifications')) {
    Route::group(['prefix' => 'notification', 'as' => 'notification.'], function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/', [NotificationController::class, 'get'])->name('data');
        Route::post('/tb-data', [NotificationController::class, 'toolbarData'])->name('tbdata');
        Route::post('mark', [NotificationController::class, 'markAsRead'])->name('mark');
        Route::post('delete', [NotificationController::class, 'delete'])->name('delete');
        Route::get('/{id}', [NotificationController::class, 'show'])->name('show');
        Route::delete('/{id}/destroy', [NotificationController::class, 'destroy'])->name('destroy');
    });
}
