<?php

return [
    'version' => '1.0.0',

    'app_name' => env('APP_NAME', 'ISP'),
    'app_title' => env('APP_TITLE', 'Internet Service Provider'),
    'app_tagline' => env('APP_TAGLINE', 'Internet Service Provider System'),
    'meta_description' => env('APP_META_DESC', 'Internet Service Provider System powered by FIDZ'),
    'meta_author' => env('APP_META_AUTHOR', 'FIDZ'),
    'meta_keywords' => env('APP_META_KEY', 'isp'),

    'template' => env('TEMPLATE', 'default'),
    'theme' => env('THEME', 'default'),
    'show_panel' => env('SHOW_PANEL', false),
    'show_footer' => env('SHOW_FOOTER', false),
    'show_scroll_to_top' => env('SCROLL_TOP', false),

    'use_logo_image' => env('USE_LOGO_IMAGE', true),
    'logo_image_path' => env('LOGO_IMAGE_PATH', '/img/logo.png'),

    'show_navbar' => env('SHOW_NAVBAR', true),
    'show_navbar_login' => env('SHOW_NAVBAR_LOGIN', true),
    'show_navbar_search' => env('SHOW_NAVBAR_SEARCH', true),
    'show_navbar_notifications' => env('SHOW_NAVBAR_NOTIFICATIONS', false),

    'welcome_bg_image_path' => env('WELCOME_BG_IMAGE_PATH', '/img/bg/bg-home.jpg'),
    'login_bg_image_path' => env('LOGIN_BG_IMAGE_PATH', '/img/bg/bg-home.jpg'),
    'register_bg_image_path' => env('REGISTER_BG_IMAGE_PATH', '/img/bg/bg-home.jpg'),
    'password_reset_bg_image_path' => env('PASSWORD_RESET_IMAGE_PATH', '/img/bg/bg-home.jpg'),

    'captcha_status' => [
        'contact_form' => env('CONTACT_FORM_USE_CAPTCHA', false),
        'login_form' => env('LOGIN_FORM_USE_CAPTCHA', false),
        'register_form' => env('REGISTER_FORM_USE_CAPTCHA', false),
        'reset_password_form' => env('RESET_PASSWORD_FORM_USE_CAPTCHA', false),
        'coming_soon_form' => env('COMING_SOON_FORM_USE_CAPTCHA', false),
    ],

    'use_cdn' => env('USE_CDN', false),

    'copyright' => '&copy; 2022 FIDZ - All Rights Reserved',

    'coming_soon_status' => env('COMING_SOON_STATUS', false),
    'coming_soon_etd' => env('COMING_SOON_ETD', '2021/04/01'),

    'demo_mode_status' => env('DEMO_MODE', false),

    'backend' => [
        'template' => env('BACKEND_TEMPLATE', 'default'),
        'theme' => env('BACKEND_THEME', 'purple'),
        'show_panel' => env('BACKEND_SHOW_PANEL', false),
        'show_footer' => env('BACKEND_SHOW_FOOTER', true),
        'show_scroll_to_top' => env('BACKEND_SCROLL_TOP', false),
    ],

    'frontend' => [
        'template' => env('FRONTEND_TEMPLATE', 'default'),
        'theme' => env('FRONTEND_THEME', 'purple'),
        'show_panel' => env('FRONTEND_SHOW_PANEL', false),
        'show_footer' => env('FRONTEND_SHOW_FOOTER', true),
        'show_scroll_to_top' => env('FRONTEND_SCROLL_TOP', false),
    ],

    'one' => [
        'theme' => env('ONE_THEME', 'default'),
        'show_panel' => env('ONE_SHOW_PANEL', false),
        'logo_image_path' => env('ONE_LOGO_IMAGE_PATH', '/img/logo_wiss_ccbs_white.png'),
    ],

    'use_notifications' => env('USE_NOTIFICATIONS', false),
    'notification_port' => env('NOTIFICATION_PORT', 6001),

    //Enable/Disable API including Laravel Passport OAuth2
    'enable_api' => env('ENABLE_API', false),

    'force_ssl' => env('FORCE_SSL', false),

    // 'force_login' => env('FORCE_LOGIN', true),
    'force_login' => true,

    'enable_webpush' => env('ENABLE_WEBPUSH', false),
];
