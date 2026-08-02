<?php

namespace Core\Notification\Models;

use Core\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationTo extends BaseModel
{
	protected $table = 'notification_to';
	public $timestamps = true;

	protected $fillable = [
		'uuid',
		'notification_id',
		'user_id',
		'is_open',
		'is_read',
		'is_close',
		'created_at',
		'updated_at',		
		'created_by',
		'updated_by',
	];

	public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'notification_id', 'id');
    }
}
