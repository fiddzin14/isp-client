<?php

namespace App\Models\Main\Setting;

use App\Models\Main\Setting\Traits\Attribute\SettingAttribute;
use App\Models\Main\Setting\Traits\Relationship\SettingRelationship;
use Illuminate\Database\Eloquent\Model;
use Kodeine\Metable\Metable;

/**
 * Class Setting.
 */
class Setting extends Model
{
    use SettingAttribute,
        SettingRelationship,
        Metable;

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
    protected $fillable = ['name', 'uuid', 'created_by', 'updated_by'];

    /**
     * Setting Meta Table.
     *
     * @var string
     */
    protected $metaTable = 'settings_meta'; //optional.

    /**
     * Default Metas.
     *
     * @var string
     */
    public $defaultMetaValues = [
        'status' => 1,
    ];

    /**
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table = 'settings';
        $this->primaryKey = 'id';
    }
}
