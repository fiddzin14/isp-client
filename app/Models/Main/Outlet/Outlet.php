<?php

namespace App\Models\Main\Outlet;

use App\Models\Main\Outlet\Traits\Attribute\OutletAttribute;
use App\Models\Main\Outlet\Traits\Relationship\OutletRelationship;
use App\Models\Main\Outlet\Traits\Scope\OutletScope;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Outlet.
 */
class Outlet extends Model
{
    use OutletScope,
        OutletAttribute,
        OutletRelationship;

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
    protected $fillable = ['outlet_code', 'outlet_name', 'is_active', 'created_by', 'updated_by','pic','email','address','province','city','kecamatan','kelurahan','kode_pos','longitude','latitude','description','pic_contact','manager', 'outlet_type', 'no_telp'];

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
        $this->table = 'outlets';
        $this->primaryKey = 'id';
        
    }
}
