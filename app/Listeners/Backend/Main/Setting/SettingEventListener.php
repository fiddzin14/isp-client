<?php

namespace App\Listeners\Backend\Main\Setting;

/**
 * Class SettingEventListener.
 */
class SettingEventListener
{
    /**
     * @var string
     */
    private $history_slug = 'Setting';

    /**
     * @param $event
     */
    public function onUpdated($event)
    {
        history()->withType($this->history_slug)
            ->withEntity($event->setting->getKey())
            ->withText('trans("settings.history.updated") <strong>{setting}</strong>')
            ->withIcon('save')
            ->withClass('bg-warning')
            ->withAssets([
                'setting_link' => ['admin.main.setting.index', $event->setting->name],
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
            \App\Events\Backend\Main\Setting\SettingUpdated::class,
            'App\Listeners\Backend\Main\Setting\SettingEventListener@onUpdated'
        );
    }
}
