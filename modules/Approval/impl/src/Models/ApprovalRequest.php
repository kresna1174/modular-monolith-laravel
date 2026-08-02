<?php

namespace Modules\Approval\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRequest extends Model
{
    protected $table = 'approval_requests';
    protected $fillable = [
        'uuid',
        'source_type',
        'source_id',
        'current_step_number',
        'status',
        'created_by',
        'updated_by',
    ];

    public $timestamps = true;

    /**
     * Morph relation back to the triggering document model.
     */
    public function approvable()
    {
        return $this->morphTo('approvable', 'source_type', 'source_id');
    }

    public function histories()
    {
        return $this->hasMany(ApprovalRequestHistory::class, 'request_id', 'id');
    }

    public function dynamicApprovers()
    {
        return $this->hasMany(ApprovalRequestUser::class, 'request_id', 'id');
    }
}

?>
