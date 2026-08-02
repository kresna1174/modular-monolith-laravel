<?php

namespace Core\Email\Models;

use Core\Models\BaseModel;
use Core\Models\EnumModel;

class LogEmail extends BaseModel
{
    protected $connection = 'log';
    protected $table = 'email';
	public $timestamps = false;
	public static $snakeAttributes = false;

	const STATUS_FAILED = 'failed';
	const STATUS_NOT_SEND = 'not send';
	const STATUS_SUCCESS = 'success';
    const ENUM_STATUS = [
		self::STATUS_NOT_SEND => 'Not Send',
		self::STATUS_FAILED => 'Failed',
        self::STATUS_SUCCESS => 'Success'
    ];

	protected $casts = [];

	protected $fillable = [
        'id',
		'to',
		'title',
		'message',
		'status_kirim',
		'time_send',
		'no_send',
		'ip_address',
		'browser',
		'platform',
        'uuid',
		'ref',
		'ref_id',
		'batch_number',
		'attachment'
	];

    public function enumStatus()
    {
        return new EnumModel(self::ENUM_STATUS);
    }
}
