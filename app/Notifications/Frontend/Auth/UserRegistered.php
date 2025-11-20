<?php

namespace App\Notifications\Frontend\Auth;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class UserRegistered extends Notification implements ShouldQueue
{
    use Queueable;

    // use SerializesModels;

    /**
     * @var
     */
    public $user;

    /**
     * Create a new notification instance.
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        // return ['database'];
        return ['mail', 'database', WebPushChannel::class];
        // return [SmsChannel::class];
        // return [WebPushChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(trans('frontend.name').' - '.trans('history.backend.users.new_registration'))
            ->line(trans(
                'history.backend.users.new_registration_detail',
                [
                    'name' => $this->user->name,
                    'date' => Carbon::now()->format('H:i:s'),
                ]
            ))
            ->action(trans('buttons.general.view'), route('admin.auth.user.show', $this->user->getRouteKey()));
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'subject' => trans('history.backend.users.new_registration'),
            'message' => trans('history.backend.users.new_registration_summary', ['name' => $this->user->name]),
            'details' => $this->toMail($notifiable),
            'icon' => 'fa fa-plus',
            // 'user' => 'Main',
            'user' => config('main.app_name'),
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
        ];
    }

    /*
     * Get the voice representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    // public function toSms($notifiable)
    // {
    //     return [
    //         'to' => $notifiable->phone,
    //         'content' => trans('history.backend.users.new_registration'),
    //         'date' => $notifiable->created_at->format('Y-m-d H:i:s'),
    //     ];
    // }

    /*
     * Use WebPush notification.
     *
     * @param  mixed  $notifiable
     * @return WebPushMessage
     */
    public function toWebPush($notifiable, $notification)
    {
        return (new WebPushMessage)
            ->title(trans('history.backend.users.new_registration'))
            ->icon('favicon.png')
            ->body(trans('history.backend.users.new_registration_summary', ['name' => $this->user->name]))
            ->action('View Notification', 'view_notification')
            ->options(['TTL' => 1000]);
        // ->data(['id' => $notification->id])
            // ->badge()
            // ->dir()
            // ->image()
            // ->lang()
            // ->renotify()
            // ->requireInteraction()
            // ->tag()
            // ->vibrate()
    }
}
