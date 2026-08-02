<?php

namespace Core\CommentHistory\Validations;

use Core\DataValidation;

class CommentHistoryValidation extends DataValidation
{
    public function rules(): array 
    {
        return self::rules();
    }
    
    public static function abstractRules(): array
    {                     
        $rules = [
            'comment' => 'required',
            'comment.response' => 'required',
            'attachment.*.file' => 'required'
        ];

        return $rules;
    }    
}
