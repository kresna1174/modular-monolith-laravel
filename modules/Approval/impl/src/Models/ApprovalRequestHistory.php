<?php

namespace Modules\Approval\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRequestHistory extends Model
{
    protected $table = 'approval_request_histories';
    protected $fillable = [
        'uuid',
        'request_id',
        'step_number',
        'approver_user_id',
        'status',
        'comment',
        'created_by',
        'updated_by',
    ];

    public $timestamps = true;

    public function request()
    {
        return $this->belongsTo(ApprovalRequest::class, 'request_id', 'id');
    }
}

?>
