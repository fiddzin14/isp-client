<?php

namespace App\Models\Main\WebSetting\Traits\Relationship;

use App\Models\Auth\User;

/**
 * Class WebSettingRelationship.
 */
trait WebSettingRelationship
{
    //default relationships:

    /**
     * @return mixed
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return mixed
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
