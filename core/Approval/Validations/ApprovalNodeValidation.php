<?php

namespace Core\Approval\Validations;

use Core\DataValidation;

class ApprovalNodeValidation extends DataValidation
{
    public function rules(): array 
    {
        return self::rules();
    }
    
    public static function abstractRules($name = 'node'): array
    {                     
        $rules = [
            $name => 'required',
            $name.'.*.user_type' => 'required',            
            $name.'.*.user_id' => 'required_without:'.$name.'.*.pos_id',
            $name.'.*.pos_id' => 'required_without:'.$name.'.*.user_id'            
        ];

        return $rules;
    }    
}
