<?php

namespace App\Models\Main\Menu;

use App\Models\Main\Menu\Traits\Attribute\MenuAttribute;
use App\Models\Main\Menu\Traits\Relationship\MenuRelationship;
use App\Models\Main\Menu\Traits\Scope\MenuScope;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Menu.
 */
class Menu extends Model
{
    use MenuScope,
        MenuAttribute,
        MenuRelationship;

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
    //protected $dates = ['created_at','updated_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [];

    /**
     * Disable timestamps.
     *
     * @var string
     */
    public $timestamps = false;

    /**
     * Varchar/string primary key, not incrementing.
     *
     * @var string
     */
    // protected $keyType = 'string';

    // public $incrementing = false;

    /**
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table = 'menu';
        // $this->primaryKey = 'kode_modul';
        $this->primaryKey = 'id';

        // $this->connection = KoperasiHelper::getConn();
    }
}
