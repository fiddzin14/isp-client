<?php

namespace App\Listeners\Api\Auth;

/**
 * Class UserEventListener.
 */
class UserEventListener
{
    /**
     * @var string
     */
    private $history_slug = 'User';

    /**
     * @param $event
     */
    public function onLoggedIn($event)
    {
        \Log::debug('API: User Logged In: '.$event->user->full_name);
    }

    /**
     * @param $event
     */
    public function onLoggedOut($event)
    {
        \Log::debug('API: User Logged Out: '.$event->user->full_name);
    }

    /**
     * @param $event
     */
    public function onRegistered($event)
    {
        \Log::debug('API: User Registered: '.$event->user->full_name);

        history()->withType($this->history_slug)
            ->withEntity($event->user->getKey())
            ->withText('trans("history.backend.users.new_registration") <strong>{user}</strong>')
            ->withIcon('plus')
            ->withClass('bg-green')
            ->withAssets([
                'user_link' => ['admin.auth.user.show', $event->user->full_name, $event->user->getRouteKey()],
            ])
            ->log();
    }

    /**
     * @param $event
     */
    public function onConfirmed($event)
    {
        \Log::debug('API: User Confirmed: '.$event->user->full_name);

        history()->withType($this->history_slug)
            ->withEntity($event->user->getKey())
            ->withText('trans("history.backend.users.confirmed_mail") <strong>{user}</strong>')
            ->withIcon('save')
            ->withClass('bg-warning')
            ->withAssets([
                'user_link' => ['admin.auth.user.show', $event->user->full_name, $event->user->getRouteKey()],
            ])
            ->log();
    }

    /**
     * @param $event
     */
    public function onPhoneConfirmed($event)
    {
        \Log::debug('API: User Phone Confirmed: '.$event->user->full_name);

        history()->withType($this->history_slug)
            ->withEntity($event->user->getKey())
            ->withText('trans("history.backend.users.confirmed_phone") <strong>{user}</strong>')
            ->withIcon('save')
            ->withClass('bg-warning')
            ->withAssets([
                'user_link' => ['admin.auth.user.show', $event->user->full_name, $event->user->getRouteKey()],
            ])
            ->log();
    }

    /**
     * @param $event
     */
    public function onActivated($event)
    {
        \Log::debug('API: User Activated: '.$event->user->full_name);

        history()->withType($this->history_slug)
            ->withEntity($event->user->getKey())
            ->withText('trans("history.backend.users.activated") <strong>{user}</strong>')
            ->withIcon('save')
            ->withClass('bg-warning')
            ->withAssets([
                'user_link' => ['admin.auth.user.show', $event->user->full_name, $event->user->getRouteKey()],
            ])
            ->log();
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param \Illuminate\Events\Dispatcher $events
     */
    public function subscribe($events)
    {
        $events->listen(
            \App\Events\Api\Auth\UserLoggedIn::class,
            'App\Listeners\Api\Auth\UserEventListener@onLoggedIn'
        );

        $events->listen(
            \App\Events\Api\Auth\UserLoggedOut::class,
            'App\Listeners\Api\Auth\UserEventListener@onLoggedOut'
        );

        $events->listen(
            \App\Events\Api\Auth\UserRegistered::class,
            'App\Listeners\Api\Auth\UserEventListener@onRegistered'
        );

        $events->listen(
            \App\Events\Api\Auth\UserConfirmed::class,
            'App\Listeners\Api\Auth\UserEventListener@onConfirmed'
        );

        $events->listen(
            \App\Events\Api\Auth\UserPhoneConfirmed::class,
            'App\Listeners\Api\Auth\UserEventListener@onPhoneConfirmed'
        );

        $events->listen(
            \App\Events\Api\Auth\UserActivated::class,
            'App\Listeners\Api\Auth\UserEventListener@onActivated'
        );
    }
}
