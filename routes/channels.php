<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

// Broadcast::channel('user.{id}', function ($user, $id) {
//     return (int) $user->id === (int) $id;
// });

if (config('main.use_notifications')) {
    Route::post('/broadcasting/auth', '\Illuminate\Broadcasting\BroadcastController@authenticate')->middleware('web');

    Broadcast::channel('user.{id}', function ($user, $id) {
        return $user->uuid === $id;
    });

    if (config('main.enable_api')) {
        Route::post('/broadcasting/auth/api', '\Illuminate\Broadcasting\BroadcastController@authenticate')->middleware('auth:api');
    }
}
