<?php

namespace App\Models\Main\Category;

use App\Models\Main\Category\Traits\Attribute\CategoryAttribute;
use App\Models\Main\Category\Traits\Relationship\CategoryRelationship;
use App\Models\Main\Category\Traits\Scope\CategoryScope;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Category.
 */
class Category extends Model
{
    use CategoryScope,
        CategoryAttribute,
        CategoryRelationship;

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
    protected $fillable = ['category_id', 'category_name', 'category_status', 'created_at', 'updated_at'];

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
        $this->table = 'categories';
        $this->primaryKey = 'id';
        
    }
}
