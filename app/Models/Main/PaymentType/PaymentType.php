<?php

namespace App\Models\Main\PaymentType;

use App\Models\Main\PaymentType\Traits\Attribute\PaymentTypeAttribute;
use App\Models\Main\PaymentType\Traits\Relationship\PaymentTypeRelationship;
use App\Models\Main\PaymentType\Traits\Scope\PaymentTypeScope;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PaymentType.
 */
class PaymentType extends Model
{
    use PaymentTypeScope,
        PaymentTypeAttribute,
        PaymentTypeRelationship;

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
    protected $fillable = ['type', 'type_name', 'is_debt', 'is_cash', 'is_confirm', 'is_active'];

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
        $this->table = 'payment_type';
        $this->primaryKey = 'id';
        
    }
}
