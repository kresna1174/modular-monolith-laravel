<?php

namespace Core\QueryLog\Models;

use Core\Models\BaseModel;

class QueryLog extends BaseModel
{  
	protected $table = 'query_log';
	public $timestamps = true;
    
    protected $fillable = [
        'uuid',
		'module',
        'controller',
        'method',
        'desciption',
        'query',
        'time',
        'explain',
        'params'
	];
}
