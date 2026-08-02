<?php

namespace Core\CommentHistory\Services\Traits;

use Core\DateHelper;

trait CommentHistoryServiceTrait 
{
    public function getComment($id) 
    {
        $transaction = $this->repository->findOrFail($id);        
        $commentHistory = $this->transactionManagerService->commentHistory($transaction)->get();
        return $this->renderComment($commentHistory);
    }

    protected function renderComment($commentHistory)
    {
        $result = [];

        foreach ($commentHistory as $comment) {            
            $result[] = $this->resultComment($comment);
        }

        return $result;
    }

    protected function resultComment($comment)
    {
        $resultComment = $comment->toArray();  
        $responseTime = null;

        if (is_null($comment->response)) {        
            $resultComment['updated_at'] = null;
            $resultComment['complete_name'] = null;
        } else {
            if ($comment->updated_at) {
                $responseTime = DateHelper::timeInternal($comment->created_at, $comment->updated_at);
                $responseTime = ($responseTime == '00:00:00') ? null : $responseTime;
            }
        }
        
        $resultComment['response_time'] = $responseTime;
        $resultComment['attachment'] = $comment->attachment;

        return $resultComment;
    }
}