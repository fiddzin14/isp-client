<?php

namespace App\Models\Main\WebSetting\Traits\Attribute;

/**
 * Class WebSettingAttribute.
 */
trait WebSettingAttribute
{
    /**
     * @return bool
     */
    public function isActive()
    {
        return true;
    }

    // Setters

    /**
     * @param int    $value
     */
    public function setUpdatedByAttribute($value)
    {
        if ($value <= 0) {
            $this->attributes['updated_by'] = null;
        } else {
            $this->attributes['updated_by'] = intval($value);
        }
    }

    // Getters

    /**
     * @return string
     */
    public function getUpdatedAtLabelAttribute()
    {
        if ($this->updated_at != null) {
            return $this->updated_at->format('d M Y H:i:s');
        }

        return '-';
    }

    /**
     * @return string
     */
    public function getUpdatedByLabelAttribute()
    {
        if ($this->updated_by != null) {
            return $this->updater->name;
        }

        return '-';
    }
}
