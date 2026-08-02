<?php

namespace Core\CommentHistory\Models;

use App\Models\AdmPos;
use App\Models\AdmUser;
use Core\Models\BaseModel;

class CommentHistory extends BaseModel
{
	const USER_TYPE_USER = 1;
    const USER_TYPE_VENDOR = 2;
    
	protected $table = 'comment_history';
	public $timestamps = true;

	protected $fillable = [
		'uuid',
        'trans_id',
        'ref',
        'ref_id',
        'user_id',
        'pos_id',
        'activity',
        'response',
        'notes',
        'created_by',
        'updated_by',
		'code',
		'user_type'
	];

	/**
	 * Relationships
	 */

	public function user()
	{
		return $this->belongsTo(AdmUser::class, 'user_id', 'id');
	}

    public function position()
	{
		return $this->belongsTo(AdmPos::class, 'pos_id', 'pos_id');
	}

    public function attachment()
	{
		return $this->hasMany(CommentHistoryAttachment::class, 'comment_history_id', 'id');
	}
}
