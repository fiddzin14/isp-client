<?php

use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\User\AccountController;
use App\Http\Controllers\Frontend\User\DashboardController;
use App\Http\Controllers\Frontend\User\ProfileController;
use Illuminate\Support\Facades\Route;

/*
 * Frontend Controllers
 * All route names are prefixed with 'frontend.'.
 */

if (config('main.force_login') == true) {
    Route::get('/', [HomeController::class, 'index'])->middleware(['auth'])->name('index');
} else {
    Route::get('/', [HomeController::class, 'index'])->name('index');
}

Route::get('privacy-policy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('term-of-services', [HomeController::class, 'termOfServices'])->name('tos');
Route::get('cookie-policy', [HomeController::class, 'cookiePolicy'])->name('cookie');

Route::post('contact/send', [ContactController::class, 'send'])->name('contact.send')->middleware(['throttle:20,10']);

/*
 * These frontend controllers require the user to be logged in
 * All route names are prefixed with 'frontend.'
 * These routes can not be hit if the password is expired
 */
Route::group(['middleware' => ['auth', 'password_expires'], 'prefix' => 'user'], function () {
    Route::group(['namespace' => 'User', 'as' => 'user.'], function () {
        // User Dashboard Specific
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // User Account Specific
        Route::get('account', [AccountController::class, 'index'])->name('account');

        // User Profile Specific
        Route::patch('profile/update', [ProfileController::class, 'update'])->name('profile.update');
    });
});
