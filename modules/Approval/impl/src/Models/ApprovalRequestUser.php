<?php

namespace Modules\Approval\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRequestUser extends Model
{
    protected $table = 'approval_request_users';
    protected $fillable = [
        'uuid',
        'request_id',
        'step_number',
        'user_id',
        'created_by',
        'updated_by',
    ];

    public $timestamps = true;
}

?>
