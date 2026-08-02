<?php

namespace Modules\Employee\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeRole extends Model
{
    protected $table = 'employee_role';
    protected $primaryKey = 'id';
    protected $fillable = [
        'employee_id',
        'role_id',
    ];

    public $timestamps = true;
}

?>
