<?php

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

if (config('main.enable_api')) {
    require __DIR__.'/api/main.php';
    require __DIR__.'/api/auth.php';
    require __DIR__.'/api/user.php';
    require __DIR__.'/api/contact.php';

    if (config('main.use_notifications')) {
        require __DIR__.'/api/notification.php';
    }
}
