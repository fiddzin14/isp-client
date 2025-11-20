<?php

namespace App\Models\Main\OutletType;

use App\Models\Main\OutletType\Traits\Attribute\OutletTypeAttribute;
use App\Models\Main\OutletType\Traits\Relationship\OutletTypeRelationship;
use App\Models\Main\OutletType\Traits\Scope\OutletTypeScope;
use Illuminate\Database\Eloquent\Model;

/**
 * Class OutletType.
 */
class OutletType extends Model
{
    use OutletTypeScope,
        OutletTypeAttribute,
        OutletTypeRelationship;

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
    protected $dates = ['created_at','updated_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['type_name', 'is_warehouse'];

    /**
     * Varchar/string primary key, not incrementing.
     *
     * @var string
     */
    // // protected $keyType = 'string';
    // // public $incrementing = false;

    /**
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table = 'outlet_type';
        $this->primaryKey = 'id';
        
    }
}
