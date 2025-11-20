<?php

namespace App\Notifications\Api\Auth;

use App\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

/**
 * Class UserNeedsPhoneConfirmation.
 */
class UserNeedsPhoneConfirmation extends Notification
{
    use Queueable;

    /**
     * @var
     */
    protected $confirmation_code;

    protected $phone_number;

    protected $exp;

    /**
     * UserNeedsPhoneConfirmation constructor.
     *
     * @param $confirmation_code
     */
    public function __construct($confirmation_code, $phone, $exp)
    {
        $this->confirmation_code = $confirmation_code;
        $this->phone_number = $phone;
        $this->exp = $exp;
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
        Log::debug('sending SMS');
        $time = $this->exp->format('H:i');

        return [
            'to' => $this->phone_number,
            'content' => trans('auth.confirmation.confirm_sms_content', ['code' => $this->confirmation_code, 'time' => $time]),
            'date' => $notifiable->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
