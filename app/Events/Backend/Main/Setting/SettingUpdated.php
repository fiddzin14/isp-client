<?php

namespace App\Events\Backend\Main\Setting;

use Illuminate\Queue\SerializesModels;

/**
 * Class SettingUpdated.
 */
class SettingUpdated
{
    use SerializesModels;

    /**
     * @var
     */
    public $setting;

    /**
     * @param $setting
     */
    public function __construct($setting)
    {
        $this->setting = $setting;
    }
}
