<?php

namespace App\Notifications\Api\Contact;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Class AdminMessageReceived.
 */
class AdminMessageReceived extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var
     */
    protected $data;

    protected $user;

    /**
     * UserNeedsConfirmation constructor.
     *
     * @param $confirmation_code
     */
    public function __construct($data, $user)
    {
        $this->data = $data;
        $this->user = $user;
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
        $notes = '<br>'.trans('mail.contact.data.name').$this->data['user_name'];
        $notes .= '<br>'.trans('mail.contact.data.email').$this->data['user_email'];
        $notes .= '<br>'.trans('mail.contact.data.phone').$this->data['phone'];
        $notes .= '<br>'.trans('mail.contact.data.topic').$this->data['message_type'];
        $notes .= '<br>'.trans('mail.contact.data.subject').$this->data['subject'];
        $notes .= '<br>'.trans('mail.contact.data.message').$this->data['body'];

        return (new MailMessage)
            ->subject(config('main.app_name').' -  '.trans('mail.contact.received', ['name' => $this->data['user_name']]))
            ->view('mail.system', [
                'app_name' => config('main.app_name'),
                'application_name' => config('main.app_name'),
                'subject' => trans('mail.contact.subject', ['app_name' => config('main.app_name')]),
                'header' => trans('mail.greeting'),
                'messages' => trans('mail.contact.email_body_title'),
                'notes' => $notes,
                'regards' => trans('mail.regards'),
                // 'signature' => trans('mail.signature'),
                'signature' => config('main.app_name'),
                'link' => null,
                'link_name' => null,
                'link_help' => null,
                'thanks' => trans('mail.thank_you_for_using_app'),
                'copyright' => config('main.copyright'),
                'noreply' => trans('mail.no_reply'),
            ]);
    }
}
