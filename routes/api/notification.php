<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'notification',
    'as' => 'notification.',
    'namespace' => 'Api\Notification',
    'middleware' => ['auth:api'],
], function () {
    Route::post('/', 'NotificationController@index');
    Route::get('summary', 'NotificationController@summary');
    Route::get('unread', 'NotificationController@unread');
    Route::get('detail/{notification}', 'NotificationController@read');
    Route::post('read', 'NotificationController@readPost');
    Route::get('show/{notification}', 'NotificationController@show');
    Route::get('read-all', 'NotificationController@readAll');
    Route::get('delete-all', 'NotificationController@destroyAll');
    Route::post('delete', 'NotificationController@destroy');
});
