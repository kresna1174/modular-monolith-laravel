<?php

namespace Core\Transaction\Services\Traits;

use Core\Approval\Services\Traits\ApprovalServiceTrait;
use Core\CommentHistory\Services\Traits\CommentHistoryServiceTrait;

trait TransactionServiceTrait
{
    use CommentHistoryServiceTrait, ApprovalServiceTrait;

    public function getActivity() 
    {
        return $this->transactionManagerService->enumActivity()->get();
    }

    public function getResponse() 
    {
        return $this->transactionManagerService->enumResponse()->get();
    }

    public function getActivityResponse($id = null) 
    {
        return $this->transactionManagerService->enumResponse()->get();
    }

}