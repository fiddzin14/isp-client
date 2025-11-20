<?php

namespace App\Models\Main\Customer;

use App\Models\Main\Customer\Traits\Attribute\CustomerAttribute;
use App\Models\Main\Customer\Traits\Relationship\CustomerRelationship;
use App\Models\Main\Customer\Traits\Scope\CustomerScope;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Customer.
 */
class Customer extends Model
{
    use CustomerScope,
        CustomerAttribute,
        CustomerRelationship;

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
    protected $fillable = ['cust_code', 'cust_name', 'is_active', 'created_by', 'updated_by','contact','email','address','province','city','kecamatan','kelurahan','kode_pos','longitude','latitude','description','reff_code','foto', 'cust_debt', 'max_kredit'];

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
        $this->table = 'customers';
        $this->primaryKey = 'id';
        
    }
}
