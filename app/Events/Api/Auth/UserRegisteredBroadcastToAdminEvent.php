<?php

namespace App\Events\Api\Auth;

use App\Models\Auth\User;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

/**
 * Class UserRegistered.
 */
class UserRegisteredBroadcastToAdminEvent implements ShouldBroadcast
{
    use SerializesModels;

    /**
     * @var
     */
    public $recipient;

    public $newUser;

    /**
     * @param $newUser
     */
    public function __construct(User $recipient, User $newUser)
    {
        $this->recipient = $recipient;
        $this->newUser = $newUser;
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
        return [
            'message_id' => $this->recipient->unreadNotifications->last()->id,
            'message_title' => trans('history.backend.users.new_registration'),
            'message_text' => trans('history.backend.users.new_registration_summary', ['name' => $this->newUser->name]),
            'message_class_name' => 'fa fa-plus',
            'message_date' => $this->newUser->created_at->format('Y-m-d H:i:s'),
            'message_date_human' => $this->newUser->created_at->diffForHumans(),
            'message_link' => route('admin.notification.show', ['id' => $this->recipient->unreadNotifications->last()->id]),
            'message_unread' => $this->recipient->unreadNotifications->count(),
            'message_count' => $this->recipient->notifications->count(),
        ];
    }
}
