<?php

namespace Modules\MasterData\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $table = 'positions';
    protected $primaryKey = 'id';
    protected $fillable = [
        'uuid',
        'name',
        'code',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    public $timestamps = true;
}

?>
