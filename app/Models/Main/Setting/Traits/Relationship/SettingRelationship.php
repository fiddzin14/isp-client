<?php

namespace App\Models\Main\Setting\Traits\Relationship;

use App\Models\Auth\User;

/**
 * Class SettingRelationship.
 */
trait SettingRelationship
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
