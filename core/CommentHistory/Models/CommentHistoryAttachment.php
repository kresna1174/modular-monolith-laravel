<?php

namespace Core\CommentHistory\Models;

use Core\Models\BaseModel;

class CommentHistoryAttachment extends BaseModel
{
    
	protected $table = 'comment_history_attachment';
	public $timestamps = true;

	protected $fillable = [
		'uuid',
        'comment_history_id',
        'file',
        'created_by',
        'updated_by',
	];

	/**
	 * Relationships
	 */

	public function commentHistory()
	{
		return $this->belongsTo(CommentHistory::class, 'comment_history_id', 'id');
	}
}
