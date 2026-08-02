<?php

namespace Core\Approval\Validations;

use Core\CommentHistory\Validations\CommentHistoryValidation;
use Core\DataValidation;

class ApprovalValidation extends DataValidation
{
    public function rules(): array 
    {
        return CommentHistoryValidation::abstractRules();
    } 
}
