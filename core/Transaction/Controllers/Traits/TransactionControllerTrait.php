<?php

namespace Core\Transaction\Controllers\Traits;

use Core\Approval\Controllers\Traits\ApprovalControllerTrait;
use Core\CommentHistory\Controllers\Traits\CommentHistoryControllerTrait;

trait TransactionControllerTrait
{
    use CommentHistoryControllerTrait, ApprovalControllerTrait;
}