<?php

use Illuminate\Support\Facades\Route;

Route::group(
    [
        'namespace' => 'Main\Setting',
        'prefix' => 'main',
        'as' => 'main.',
    ],
    function () {
        Route::get('setting', 'SettingController@index')->name('setting.index')->middleware('permission:list setting|manage setting');
        Route::get('setting/edit', 'SettingController@edit')->name('setting.edit')->middleware('permission:edit setting|manage setting');
        Route::post('setting', 'SettingController@update')->name('setting.update')->middleware('permission:edit setting|manage setting');
    }
);
