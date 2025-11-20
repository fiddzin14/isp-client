<?php

namespace App\Models\Auth\Traits\Attribute;

use App\Models\Auth\Role;
use Illuminate\Support\Facades\Hash;

/**
 * Trait UserAttribute.
 */
trait UserAttribute
{
    /**
     * @param $password
     */
    public function setPasswordAttribute($password): void
    {
        // If password was accidentally passed in already hashed, try not to double hash it
        if (
            (\strlen($password) === 60 && preg_match('/^\$2y\$/', $password)) ||
            (\strlen($password) === 95 && preg_match('/^\$argon2i\$/', $password))
        ) {
            $hash = $password;
        } else {
            $hash = Hash::make($password);
        }

        // Note: Password Histories are logged from the \App\Observer\User\UserObserver class
        $this->attributes['password'] = $hash;
    }

    /**
     * @return string
     */
    public function getFullNameAttribute()
    {
        return $this->last_name
            ? $this->first_name.' '.$this->last_name
            : $this->first_name;
    }

    /**
     * @return string
     */
    public function getNameAttribute()
    {
        return $this->full_name;
    }

    /**
     * @return mixed
     */
    public function getPictureAttribute()
    {
        return $this->getPicture();
    }

    /**
     * @return string
     */
    public function getRolesLabelAttribute()
    {
        $roles = $this->getRoleNames()->toArray();

        if (\count($roles)) {
            return implode(', ', array_map(function ($item) {
                return str_replace('-', ' ', ucwords($item, ' -'));
            }, $roles));
        }

        return 'N/A';
    }

    /**
     * @return string
     */
    public function getPermissionsLabelAttribute()
    {
        $permissions = $this->getDirectPermissions()->toArray();

        if (\count($permissions)) {
            return implode(', ', array_map(function ($item) {
                return str_replace('-', ' ', ucwords($item['name'], ' -'));
            }, $permissions));
        }

        return 'N/A';
    }

    /**
     * @return string
     */
    public function getUnconfirmedAttribute()
    {
        return false;
    }

    /**
     * @return string
     */
    public function getRoleListAttribute()
    {
        // Role 1 is Super Admin, then skip it
        if ($this->hasRole(1)) {
            return Role::find(1)->name;
        }
        $role_arr = [];
        foreach ($this->roles as $role) {
            $role_arr[] = $role->name;
        }

        return implode(',', $role_arr);
    }
}
