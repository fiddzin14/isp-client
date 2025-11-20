<?php

namespace App\Notifications\Api\Auth;

use App\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

/**
 * Class UserSendNewPin.
 */
class UserSendNewPin extends Notification
{
    use Queueable;

    /**
     * @var
     */
    protected $phone_number;

    protected $pin;

    /**
     * UserSendNewPin constructor.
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
        if (config('access.users.confirm_phone') && config('access.users.use_pin')) {
            return [SmsChannel::class];
        }
    }

    public function toSms($notifiable)
    {
        Log::debug('sending new Pin via SMS');

        return [
            'to' => $this->phone_number,
            'content' => trans('auth.confirmation.your_pin_info', ['pin' => $this->pin]),
            'date' => $notifiable->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
