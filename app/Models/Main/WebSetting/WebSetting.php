<?php

namespace App\Models\Main\WebSetting;

use App\Models\Main\WebSetting\Traits\Attribute\WebSettingAttribute;
use App\Models\Main\WebSetting\Traits\Relationship\WebSettingRelationship;
use Illuminate\Database\Eloquent\Model;

/**
 * Class WebSetting.
 */
class WebSetting extends Model
{
    use WebSettingAttribute,
        WebSettingRelationship;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table;

    /**
     * The database primary key value.
     *
     * @var string
     */
    protected $primaryKey;

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * @var array
     */
    protected $dates = ['created_at', 'updated_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['setting_category', 'setting_name', 'setting_value', 'decription', 'is_active', 'created_by', 'updated_by', 'created_at', 'updated_at'];

    /**
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table = 'web_settings';
        $this->primaryKey = 'id';
    }
}
