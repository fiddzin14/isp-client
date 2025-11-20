<?php

namespace App\Events\Frontend\Auth;

use App\Models\Auth\User;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

/**
 * Class UserRegisteredBroadcastToAdmins.
 */
class UserRegisteredBroadcastToAdmins implements ShouldBroadcast
{
    use SerializesModels;

    /**
     * @var
     */
    public $recipient;

    public $user;

    /**
     * @param $user
     */
    public function __construct(User $recipient, User $user)
    {
        $this->recipient = $recipient;
        $this->user = $user;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('user.'.$this->recipient->uuid);
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'app.backend';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array
     */
    public function broadcastWith()
    {
        $last = $this->recipient->unreadNotifications->last();

        if ($last != null) {
            $last_id = $this->recipient->unreadNotifications->last()->id;
            $link = route('admin.notification.show', ['id' => $last_id]);
        } else {
            $last_id = null;
            $link = null;
        }

        return [
            'message_id' => $last_id,
            'message_title' => trans('history.backend.users.new_registration'),
            'message_text' => trans('history.backend.users.new_registration_summary', ['name' => $this->user->name]),
            'message_class_name' => 'fa fa-plus',
            'message_date' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
            'message_date_human' => \Carbon\Carbon::now()->diffForHumans(),
            'message_link' => $link,
            'message_unread' => $this->recipient->unreadNotifications->count(),
            'message_count' => $this->recipient->notifications->count(),
        ];
    }
}
