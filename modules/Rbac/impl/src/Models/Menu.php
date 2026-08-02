<?php

namespace Modules\Rbac\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'route',
        'icon',
        'parent_id',
        'permission_id',
        'order',
    ];

    public $timestamps = true;

    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id', 'id')->orderBy('order');
    }
}

?>
