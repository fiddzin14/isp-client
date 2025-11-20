<?php

namespace App\Models\Main\QueueTransaction;

// use App\Models\Main\QueueTransaction\Traits\Attribute\QueueTransactionAttribute;
// use App\Models\Main\QueueTransaction\Traits\Relationship\QueueTransactionRelationship;
// use App\Models\Main\QueueTransaction\Traits\Scope\QueueTransactionScope;
use Illuminate\Database\Eloquent\Model;

/**
 * Class QueueTransaction.
 */
class QueueTransaction extends Model
{
    // use QueueTransactionScope,
    //     QueueTransactionAttribute,
    //     QueueTransactionRelationship;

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
    protected $fillable = ['type', 'user_id', 'time'];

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
        $this->table = 'queue_transaction';
        $this->primaryKey = 'id';
        
    }
}
