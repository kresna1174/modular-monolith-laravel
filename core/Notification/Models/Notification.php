<?php

namespace Core\Notification\Models;

use Core\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Notification extends BaseModel
{
	protected $table = 'notification';
	public $timestamps = true;

	protected $fillable = [		
		'uuid',
		'channel',
		'activity',
		'title',
		'message',
		'data',
		'url',
		'to',
		'ref',
		'ref_id',
		'created_at',
		'updated_at',		
		'created_by',
		'updated_by',	
	];

	public function to(): HasMany
    {
        return $this->hasMany(NotificationTo::class, 'notification_id', 'id');
    }

	public function close(string $user_id = null)
	{
		$result = false;
		if ($user_id) {
			$to = $this->to()->where('user_id', $user_id)->first();
			
			if ($to) {
				$to->is_close = true;
				$result = $to->save();

				if ($this->to()->where('is_close', false)->count() == 0) {
					$this->is_close = true;
					$result = $this->save();
				}
			}
		} else {
			$this->is_close = true;			
			$this->to()->update(['is_close' => true]);
			$result = $this->save();
		}

		return $result;
	}
}
