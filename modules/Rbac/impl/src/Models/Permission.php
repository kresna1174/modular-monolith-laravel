<?php

namespace Modules\Rbac\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'permissions';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'description',
    ];

    public $timestamps = true;
}

?>
