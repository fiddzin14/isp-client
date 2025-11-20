<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'These credentials do not match our records.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',

    'general_error' => 'You do not have access to do that.',
    'password_used' => 'You can not set a password that you have previously used.',
    'socialite' => [
        'unacceptable' => ':provider is not an acceptable login type.',
    ],
    'unknown' => 'An unknown error occurred',

    'login_information' => 'If you forgot your password, click <a href=":link" class="text-success">here</a> to reset.',
    'register_information' => 'Not a member yet? Click <a href=":link" class="text-success">here</a> to register.',
    'clik_login_information' => 'Already remember? Click <a href=":link" class="text-success">here</a> to Login.',
    'register_agreement' => 'By clicking Register, you are agree to our <a href=":link_terms">Terms</a> and that you have read our <a href=":link_policy">Privacy Policy</a>, including our <a href=":link_cookie">Cookie Use</a>.',
    'already_member_information' => 'Already member? please click <a href=":link" class="text-success">here</a> to Login.',
    'already_remember_information' => 'Already remember? please click <a href=":link" class="text-success">here</a> to Login.',
    'back_to_login' => 'Please click <a href=":link" class="text-success">here</a> to Login.',

    'login_button' => 'Login',
    'login_box_title' => 'Login',
    'remember_me' => 'Remember Me',
    'login_with' => 'Login with :social_media',

    'register_box_title' => 'Register',
    'register_box_info' => 'Create your new member account.',
    'reset_password_box_title' => 'Reset Password',
    'reset_password_box_info' => 'Please enter your e-mail address, then we will send your password reset link.',
    'password_update_info' => 'Please enter and confirm your new password.',
    'password_used' => 'Password already used, please try another one.',
    'register_button' => 'Register',
    'reset_password_box_title' => 'Reset Password',
    'reset_password_box_info' => 'Please enter your e-mail address, then we will send your password reset link.',

    'expired_password_box_title' => 'Password Expired',
    'expired_password_box_info' => 'Your Password has expired. You must change it before continuing.',
    'expired_password_box_button' => 'Change Password',

    'verify_box_title' => 'Verify E-mail address',
    'verify_box_info' => 'Before proceeding, please check your email for a verification link.',
    'verify_resent_info' => 'If you did not receive the email, Click <a href="#" onclick="event.preventDefault();document.getElementById(\'resent_form\').submit();" class="text-success">here</a> to request another',
    // 'verify_resent_link' => 'click here to request another',

    'logout_success' => 'Log out success.',

    'confirmation' => [
        'already_confirmed' => 'Your account is already confirmed.',
        'confirm' => 'Confirm your account!',
        'created_confirm' => 'Your account was successfully created.',
        'created_confirm_sms' => 'We have sent you an SMS to confirm your phone.',
        'created_confirm_email' => 'We have sent you an e-mail to confirm your account.',
        'created_confirm_phone' => 'We have sent you an SMS to confirm your phone.',
        'confirm_sms_content' => 'Your confirmation code is :code, and will be expired at :time. Please do not share this code with others.',
        'confirm_sms_welcome' => 'Your account has successfully activated.',
        'confirm_sms_welcome_pin' => 'Your account has successfully activated. Your PIN is :pin, Please do not share with others, including our staffs.',
        'expired' => 'Your confirmation code is expired, please request another one.',
        'created_pending' => 'Your account was successfully created and is pending approval. An e-mail will be sent when your account is approved.',
        'mismatch' => 'Your confirmation code does not match.',
        'not_found' => 'That confirmation code does not exist.',
        'pending' => 'Your account is currently pending approval.',
        'resend' => 'Your account is not confirmed. Please check the confirmation code in your e-mail.',
        'resend_sms' => 'Your account Phone number is not confirmed. Please check incoming messages on your phone.',
        'success' => 'Your account has been succesfully activated!',
        'success_email' => 'Your E-mail address has been successfully confirmed!',
        'success_phone' => 'Your Phone number has been successfully confirmed!',
        'resent' => 'A new confirmation e-mail has been sent to the address on file.',
        'resent_sms' => 'A new confirmation message has been sent.',
        'woles_please' => 'Please try again after :time',
        'logged_out' => 'You have successfully logged out.',
        'reset_pin_code_sent' => 'As your command. We have sent you an e-mail with a secret code to reset your PIN. valid until :time',
        'reset_pin_code_error' => 'PIN reset code is invalid.',
        'reset_pin_success' => 'PIN changed succesfully.',
        'reset_pin_detail_sms' => 'PIN reset code is: :token. This is NOT your new PIN, use this code to change your PIN within application.',
        'phone_not_confirmed' => 'Your Phone number is not confirmed yet.',
        'your_pin_info' => 'Your new PIN is :pin. Please do not share with others, including our staffs.',
        'welcome' => 'Welcome to :app_name',
        'welcome_summary' => 'Hello :name, Welcome to :app_name.',
        'welcome_detail' => 'Your account name: :name has successfully registered.',
        'welcome_detail_with_pin' => 'Your account name: :name has successfully registered. Here is your Transaction PIN number: :pin. Please Keep it safe.',
    ],

    'deactivated' => 'Your account has been deactivated.',
    'email_taken' => 'That e-mail address is already taken.',

    'password' => [
        'change_mismatch' => 'That is not your old password.',
        'reset_problem' => 'There was a problem resetting your password. Please resend the password reset email.',
        'password_updated' => 'Password successfully updated.',
    ],

    'pin' => [
        'change_mismatch' => 'That is not your old PIN.',
        'pin_updated' => 'PIN successfully updated',
    ],

    'registration_disabled' => 'Registration is currently closed.',
    'unable_to_authenticate' => 'An error has occured during authentication process.',
    'user_not_found' => 'User not found',

    'user' => [
        'change_email_notice' => 'If you change your e-mail you will need to confirm your new e-mail address.',

        'change_username_notice' => 'If you change your Username, you will need to re-login with your new user name.',

        'username_changed_notice' => 'If you change your Username information, you will need to re-login with your new account.',

        'email_changed_notice' => 'you will need to re-login with your new account.',
        'email_changed_need_confirm_notice' => 'You must confirm your new e-mail address before you can log in again.',

        'profile_updated' => 'Profile successfully updated.',
        'profile_picture_updated' => 'Profil picture successfully updated.',
        'password_updated' => 'Password successfully updated.',
    ],
];
