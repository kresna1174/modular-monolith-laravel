<?php

namespace Modules\Approval\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRule extends Model
{
    protected $table = 'approval_rules';
    protected $fillable = [
        'uuid',
        'source_type',
        'step_number',
        'name',
        'approver_type',
        'approver_target_id',
        'created_by',
        'updated_by',
    ];

    public $timestamps = true;
}

?>
