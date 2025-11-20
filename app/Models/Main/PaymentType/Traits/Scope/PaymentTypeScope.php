<?php

namespace App\Models\Main\PaymentType\Traits\Scope;

/**
 * Class PaymentTypeScope.
 */
trait PaymentTypeScope
{
    /**
     * @param $query
     * @param string $direction
     *
     * @return mixed
     */
    public function scopeSort($query, $direction = 'asc')
    {
        return $query->orderBy('sort', $direction);
    }

    /**
     * @param $query
     *
     * @return mixed
     */
    public function scopeActive($query, $status)
    {
        if ($status < 0) {
            return $query->where('status', '>=', 0); //all states
        } else {
            return $query->where('status', $status);
        }
    }
}
