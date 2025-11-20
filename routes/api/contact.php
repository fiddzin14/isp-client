<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'contact',
    'as' => 'contact.',
    'namespace' => 'Api\Contact',
    'middleware' => ['auth:api'], //max: 3x dalam 10 meni
], function () {
    Route::post('send', 'ContactController@send');
});

Route::group([
    'prefix' => 'contact',
    'as' => 'contact.',
    'namespace' => 'Api\Contact',
    'middleware' => ['throttle:3,10'],
], function () {
    Route::post('guest', 'ContactController@sendUnauth');
});
