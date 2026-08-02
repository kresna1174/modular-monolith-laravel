<?php

namespace Core\Approval\Models;

use App\Models\AdmPos;
use App\Models\AdmUser;
use Core\Auth;
use Core\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ApprovalRequestNode extends BaseModel
{
    const USER_TYPE_USER = 1;
    const USER_TYPE_POSITION = 2;
    const USER_TYPE_CREATOR = 3;    

    const STATUS_PENDING = 0;
    const STATUS_APPROVED = 1;
    const STATUS_REJECTED = 2;
    const STATUS_CANCELED = 3;

    const TYPE_CHECKER = 1;
    const TYPE_SIGNER = 2;

	protected $table = 'approval_request_node';
	public $timestamps = true;
    
    protected $fillable = [
        'uuid',
		'approval_request_id',
        'user_type',
        'user_id',
        'pos_id',
        'type',
        'type_seq',
        'status',
        'notes',
        'approved_at',
        'approved_by',
        'created_by',
        'updated_by'
	];

    public function isApprover($user = null) {
        $user ??= Auth::user();        

        if ($this->user_id == $user->id) {
            return true;
        }

        return false;
    }

    public function isDelegated($user = null) {
        $user ??= Auth::user();        
        $delegatedToMe = $user->employee->delegatedToMe();

        if (in_array($this->user->employee->id, $delegatedToMe)) {
            return true;
        }

        return false;
    }    

    public function prevNode() {
        return self::where('id', '<', $this->id)
            ->where('approval_request_id', $this->approval_request_id)
            ->orderBy('id', 'desc')->first();
    }

    public function nextNode() {
        return self::where('id', '>', $this->id)
            ->where('approval_request_id', $this->approval_request_id)
            ->orderBy('id', 'asc')->first();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(AdmUser::class, 'user_id', 'id');
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(AdmPos::class, 'pos_id', 'pos_id');
    }
}
