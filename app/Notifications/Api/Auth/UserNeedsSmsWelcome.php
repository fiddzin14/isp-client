<?php

namespace App\Notifications\Api\Auth;

use App\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

/**
 * Class UserNeedsSmsWelcome.
 */
class UserNeedsSmsWelcome extends Notification
{
    use Queueable;

    /**
     * @var
     */
    protected $phone_number;

    protected $pin;

    /**
     * UserNeedsSmsWelcome constructor.
     *
     * @param $phone
     * @param $pin
     */
    public function __construct($phone, $pin)
    {
        $this->phone_number = $phone;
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
            return [SmsChannel::class];
        }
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
