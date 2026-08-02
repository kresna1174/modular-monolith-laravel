<?php

namespace Core\Approval\Models;

use App\Models\AdmUser;
use Core\Auth;
use Core\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApprovalRequest extends BaseModel
{  
    const STATUS_PENDING = 0;
    const STATUS_APPROVED = 1;
    const STATUS_REJECTED = 2;
    const STATUS_CANCELED = 3;
    const STATUS_ONGOING= 4;

    const STATUS_PENDING_LABEL = 'pending';
    const STATUS_APPROVED_LABEL = 'approved';
    const STATUS_REJECTED_LABEL = 'rejected';
    const STATUS_CANCELED_LABEL = 'canceled';
    const STATUS_ONGOING_LABEL = 'ongoing';

	protected $table = 'approval_request';
	public $timestamps = true;
    
    protected $fillable = [
        'uuid',
		'approval_code',
        'approval_node_id',
        'ref',
        'ref_id',
        'approval_status_from',
        'approval_status_to',
        'approval_status',
        'status',
        'status_updated_at',
        'status_updated_by',
        'is_approved_by_admin',
        'admin_notes',
        'created_by',
        'updated_by'
	];

    public function transaction()
    {
        $model = app()->make($this->ref);
        return $model->find($this->ref_id);        
    }

    public function approvalRequestNode(): HasMany 
    {
        return $this->hasMany(ApprovalRequestNode::class, 'approval_request_id', 'id')->orderBy('id', 'asc');
    }

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(AdmUser::class, 'created_by', 'id');
    }

    public function currentNode() 
    {
        if ($this->approval_node_id) {
            return $this->approvalRequestNode()->find($this->approval_node_id);
        }

        return $this->approvalRequestNode()->where('status', ApprovalRequestNode::STATUS_PENDING)->first();
    }

    public function firstNode() 
    {
        return $this->approvalRequestNode()->first();
    }

    public function isRequester($user = null)
    {
        $user ??= Auth::user();

        return $user->id == $this->created_by;
    }

    public function isActive() 
    {
        if (!empty($this->status)) {
            return in_array($this->status, [self::STATUS_PENDING, self::STATUS_ONGOING]);
        }

        return true;
    }

    public function isPending() 
    {
        return $this->status == self::STATUS_PENDING;
    }

    public function updateCurrentNode(ApprovalRequestNode $node = null)
    {
        if ($node) {
            $this->approval_node_id = $node->id;
            $this->save();

            ApprovalRequestNode::where('approval_request_id', $this->id)
                ->where('id', '>', $node->id)
                ->update(['status' => self::STATUS_PENDING, 'updated_by' => Auth::user()->id]);
        } else {
            $this->approval_node_id = 0;
            $this->save();
        }
    }

    public function updateNodeStatus($status) 
    {
        return ApprovalRequestNode::where('approval_request_id', $this->id)->update(['status' => $status, 'updated_by' => Auth::user()->id]);
    }

    public function isDelegated($user = null) {
        $user ??= Auth::user();        
        $delegatedToMe = $user->employee->delegatedToMe();
        
        if (in_array($this->initiator->employee->id, $delegatedToMe)) {
            return true;
        }

        return false;
    }    

    public function revert($initStatus)
    {
        $this->approval_node_id = 0;
        $this->approval_status_from = $this->approval_status;
        $this->approval_status = $initStatus;
        $this->approval_status_to = $this->approval_status;
        $this->status_updated_at = date('Y-m-d H:i:s');
        $this->status_updated_by = Auth::user()->id;
        $this->updated_by = Auth::user()->id;
        $this->status = ApprovalRequest::STATUS_PENDING;
        $this->is_approved_by_admin = 0;
        $this->admin_notes = null;        

        ApprovalRequestNode::where('approval_request_id', $this->id)
            ->update([
                'status' => ApprovalRequestNode::STATUS_PENDING,
                'approved_by' => null,
                'approved_at' => null,
                'notes' => null
            ]);

        return $this->save();
    }
}
