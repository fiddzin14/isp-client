<?php

namespace App\Notifications\Backend\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Class UserAccountActive.
 */
class UserAccountActive extends Notification
{
    use Queueable;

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
            ->subject(config('main.app_name').' -  '.trans('mail.account_confirmed'))
            ->view('mail.system', [
                'application_name' => config('main.app_name'),
                'subject' => trans('mail.account_confirmed'),
                'header' => trans('mail.greeting'),
                'messages' => trans('mail.account_confirmed'),
                'regards' => trans('mail.regards'),
                'signature' => trans('mail.signature'),
                'link' => null,
                'link_name' => null,
                'link_help' => null,
                'thanks' => trans('mail.thank_you_for_using_app'),
                'copyright' => config('main.copyright'),
                'noreply' => trans('mail.no_reply'),
            ]);
    }
}
