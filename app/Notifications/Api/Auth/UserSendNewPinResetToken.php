<?php

namespace App\Notifications\Api\Auth;

use App\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

/**
 * Class UserSendNewPinResetToken.
 */
class UserSendNewPinResetToken extends Notification
{
    use Queueable;

    /**
     * The password reset token.
     *
     * @var string
     */
    protected $user;

    protected $pin;

    /**
     * UserSendNewPinResetToken constructor.
     *
     * @param $token
     */
    public function __construct($user, $pin)
    {
        $this->user = $user;
        $this->pin = $pin;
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
        if (config('access.users.confirm_phone')) {
            return [SmsChannel::class, 'mail'];
        }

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
        return (new MailMessage)
            ->subject(config('main.app_name').' - '.trans('history.backend.users.reset_pin'))
            ->line(trans(
                'history.backend.users.reset_pin_detail',
                [
                    'token' => $this->pin,
                ]
            ));
    }

    public function toSms($notifiable)
    {
        Log::debug('sending SMS with PIN reset token');
        $time = $this->phone_confirmation_expired_at->format('H:i');

        return [
            'to' => $this->phone_number,
            'content' => trans('auth.confirmation.reset_pin_detail_sms', ['token' => $this->pin]),
            'date' => $notifiable->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
