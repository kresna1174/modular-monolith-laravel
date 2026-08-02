<?php

namespace Core\Models;

use Carbon\Carbon;
use Core\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BaseModel extends Model
{
    protected static $authId;

    public static function booted()
    { 
        static::creating(function (self $model) {     
            if (in_array('uuid', $model->getFillable())) {       
                $model->uuid = Str::uuid();
            }

            if (in_array('created_by', $model->getFillable())) {          
                if (empty($model->created_by) && !empty(Auth::user())) {  
                    $model->created_by = Auth::user()->{self::$authId ?? 'id'};               
                }   
            }
        });

        static::updating(function (self $model) {        
            if (in_array('updated_by', $model->getFillable())) {      
                if (empty($model->updated_by) && !empty(Auth::user())) {  
                    $model->updated_by = Auth::user()->{self::$authId ?? 'id'};               
                }                 
            }
        });
    }

    public function serializeDate($date)
    {
        return Carbon::parse($date)->format('Y-m-d H:i:s');
    }
}