<?php

namespace App\Notifications\Api\Auth;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserActivatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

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
        return (new MailMessage)
            ->subject(config('main.app_name').' - '.trans('history.backend.users.activated'))
            ->line(trans(
                'history.backend.users.activation_detail',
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
            'subject' => trans('history.backend.users.activated'),
            'message' => trans('history.backend.users.activation_summary', ['name' => $this->user->name]),
            'details' => $this->toMail($notifiable),
            'icon' => 'fa fa-plus',
            'user' => 'Main',
            'user' => config('main.app_name'),
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
        ];
    }
}
