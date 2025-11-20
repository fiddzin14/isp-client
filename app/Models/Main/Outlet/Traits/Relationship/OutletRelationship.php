<?php

namespace App\Models\Main\Outlet\Traits\Relationship;

use App\Models\Auth\User;
use App\Models\Main\OutletType\OutletType;

/**
 * Class OutletRelationship.
 */
trait OutletRelationship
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

    /**
     * @return mixed
     */
    public function typeRelation()
    {
        return $this->belongsTo(OutletType::class, 'outlet_type');
    }

    //additional relationships:
}
