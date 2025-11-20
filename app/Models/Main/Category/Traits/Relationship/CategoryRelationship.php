<?php

namespace App\Models\Main\Category\Traits\Relationship;

use App\Models\Auth\User;

/**
 * Class CategoryRelationship.
 */
trait CategoryRelationship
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

    //additional relationships:
}
