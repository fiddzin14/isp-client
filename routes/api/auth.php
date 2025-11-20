 <?php

use Illuminate\Support\Facades\Route;

//Unauthorized Section
Route::group([
    'prefix' => 'auth',
    'as' => 'auth.',
    'namespace' => 'Api\Auth',
    // 'middleware' => ['throttle:10,1'],
], function () {
    Route::post('login', 'LoginController@login');
    Route::post('signup', 'RegisterController@register');
    Route::post('confirm/resend', 'ConfirmAccountController@sendConfirmationEmail');
    Route::post('phone/resend', 'ConfirmAccountController@sendConfirmationSms');
    Route::post('phone/confirm', 'ConfirmAccountController@confirmPhone');
    Route::get('confirm/{token}', 'ConfirmAccountController@confirm');
    Route::post('password/reset/{token}', 'ResetPasswordController@reset');
    Route::post('password/email', 'ForgotPasswordController@sendResetLinkEmail');
});

Route::group([
    'prefix' => 'auth',
    'as' => 'auth.',
    'namespace' => 'Api\Auth',
    'middleware' => ['auth:api'],
], function () {
    Route::post('logout', 'LoginController@logout');
});
