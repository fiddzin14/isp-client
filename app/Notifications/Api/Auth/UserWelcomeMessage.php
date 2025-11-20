<?php

namespace App\Notifications\Api\Auth;

use App\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

/**
 * Class UserWelcomeMessage.
 */
class UserWelcomeMessage extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var
     */
    // protected $confirmation_code;
    public $user;

    public $pin;

    /**
     * UserWelcomeMessage constructor.
     *
     * @param $confirmation_code
     */
    public function __construct($user, $pin)
    {
        $this->user = $user;
        $this->pin = $pin;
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
        if (config('access.users.confirm_phone')) {
            return [SmsChannel::class, 'mail', 'database'];
        }

        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        if (config('access.users.use_pin')) {
            return (new MailMessage)
                ->subject(trans('auth.confirmation.welcome', ['app_name' => config('main.app_name')]))
                ->line(trans('auth.confirmation.welcome_detail_with_pin', ['name' => $this->user->name, 'pin' => $this->pin]), );
        }

        return (new MailMessage)
            ->subject(trans('auth.confirmation.welcome', ['app_name' => config('main.app_name')]))
            ->line(trans('auth.confirmation.welcome_detail', ['name' => $this->user->name]), );
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toArray($notifiable)
    {
        if (config('access.users.use_pin')) {
        }

        return [
            'subject' => trans('auth.confirmation.welcome', ['app_name' => config('main.app_name')]),
            'message' => trans('auth.confirmation.welcome_summary', ['name' => $this->user->name, 'app_name' => config('main.app_name')]),
            'details' => $this->toMail($notifiable),
            'icon' => 'fa fa-check',
            'user' => 'Main',
            'user' => config('main.app_name'),
            'date' => $notifiable->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function toSms($notifiable)
    {
        Log::debug('sending welcome SMS');

        if (config('access.users.use_pin')) {
            return [
                'to' => $this->phone_number,
                'content' => trans('auth.confirmation.confirm_sms_welcome_pin', ['pin' => $this->pin]),
                'date' => $notifiable->created_at->format('Y-m-d H:i:s'),
            ];
        }

        return [
            'to' => $this->phone_number,
            'content' => trans('auth.confirmation.confirm_sms_welcome'),
            'date' => $notifiable->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
