<?php

namespace App\Notifications\Api\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Class UserNeedsConfirmation.
 */
class UserNeedsMailConfirmation extends Notification
{
    use Queueable;

    /**
     * @var
     */
    protected $confirmation_code;

    /**
     * UserNeedsConfirmation constructor.
     *
     * @param $confirmation_code
     */
    public function __construct($confirmation_code)
    {
        $this->confirmation_code = $confirmation_code;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage())
            ->subject(config('main.app_name').' -  '.trans('mail.confirm'))
            ->view('mail.system', [
                'app_name' => config('main.app_name'),
                'application_name' => config('main.app_name'),
                'subject' => trans('mail.confirm'),
                'header' => trans('mail.welcome', ['app_name' => config('main.app_name')]),
                'messages' => trans('mail.click_to_confirm'),
                'regards' => trans('mail.regards'),
                //'signature' => trans('mail.signature'),
                'signature' => config('main.app_name'),
                // 'link' => route('frontend.auth.account.confirm', $this->confirmation_code),
                'link' => '#',
                'link_name' => $this->confirmation_code,
                'link_help' => trans('mail.link_help'),
                'thanks' => trans('mail.thank_you_for_using_app'),
                'copyright' => config('main.copyright'),
                'noreply' => trans('mail.no_reply'),
            ]);
    }
}
