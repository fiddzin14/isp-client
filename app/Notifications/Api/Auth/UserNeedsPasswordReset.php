<?php

namespace App\Notifications\Api\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Class UserNeedsPasswordReset.
 */
class UserNeedsPasswordReset extends Notification
{
    use Queueable;

    /**
     * The password reset token.
     *
     * @var string
     */
    public $token;

    /**
     * UserNeedsPasswordReset constructor.
     *
     * @param $token
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's channels.
     *
     * @param mixed $notifiable
     *
     * @return array|string
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage())
            ->subject(config('main.app_name').' -  '.trans('mail.password_reset_subject'))
            ->view('mail.system', [
                'app_name' => config('main.app_name'),
                'application_name' => config('main.app_name'),
                'subject' => trans('mail.password_reset_subject'),
                'header' => trans('mail.hello'),
                'messages' => trans('mail.password_cause_of_email').trans('mail.password_if_not_requested').trans('mail.click_to_reset'),
                'regards' => trans('mail.regards'),
                //'signature' => trans('mail.signature'),
                'signature' => config('main.app_name'),
                // 'link' => route('frontend.auth.password.reset.form', $this->token),
                'link' => null,
                'link_name' => $this->token,
                'link_help' => trans('mail.link_help'),
                'thanks' => trans('mail.thank_you_for_using_app'),
                'copyright' => config('main.copyright'),
                'noreply' => trans('mail.no_reply'),
            ]);
    }
}
