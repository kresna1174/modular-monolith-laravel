<?php

namespace Modules\Employee\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'id';
    protected $fillable = [
        'uuid',
        'name',
        'code',
        'email',
        'department_id',
        'position_id',
        'division_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    public $timestamps = true;
}

?>
