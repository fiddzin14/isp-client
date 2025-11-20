<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'user',
    'as' => 'user.',
    'namespace' => 'Api\User',
    'middleware' => ['auth:api'],
], function () {
    Route::get('profile', 'ProfileController@detail');
    Route::post('profile', 'ProfileController@update');
    Route::post('picture', 'ProfileController@updatePicture');
    Route::post('password/change', 'ChangePasswordController@changePassword');
    Route::get('pin/reset', 'ChangePasswordController@pinResetCode');
    Route::post('pin/reset', 'ChangePasswordController@resetPin');
    Route::post('pin/change', 'ChangePasswordController@changePin');
});
