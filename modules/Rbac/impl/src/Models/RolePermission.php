<?php

namespace Modules\Rbac\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $table = 'role_permission';
    protected $primaryKey = 'id';
    protected $fillable = [
        'role_id',
        'permission_id',
    ];

    public $timestamps = true;

    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }
}

?>
