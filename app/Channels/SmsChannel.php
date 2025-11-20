<?php

namespace App\Channels;

use DB;
use Illuminate\Notifications\Notification;

class SmsChannel
{
    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     */
    public function send($notifiable, Notification $notification)
    {
        $message = $notification->toSms($notifiable);

        //Sending SMS via Gammu SMS Daemon
        try {
            $outbox = DB::connection('gammu')->table('outbox')->insert([
                'DestinationNumber' => $message['to'],
                'TextDecoded' => $message['content'],
                'CreatorID' => app_name(),
            ]);
        } catch (\Exception $e) {
            //
        }
    }
}
