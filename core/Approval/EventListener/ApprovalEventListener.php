<?php

namespace Core\Approval\EventListener;

use Core\Approval\EventListener\Interfaces\ApprovalEventListenerInterface;
use Core\Approval\Models\ApprovalRequest;
use Core\Approval\Workflow\ApprovalWorkflow;
use Core\CommentHistory\CommentHistoryManager;

class ApprovalEventListener implements ApprovalEventListenerInterface
{
    protected $workflow;
    protected $commentHistoryManager;
    public function __construct(ApprovalWorkflow $workflow, CommentHistoryManager $commentHistoryManager)
    {
        $this->workflow = $workflow;
        $this->commentHistoryManager = $commentHistoryManager;        
    }

    public function beforeStart(ApprovalRequest $oldRequest) {

    }

    public function afterStart(ApprovalRequest $oldRequest, ApprovalRequest $newRequest){

    }

    public function beforeApprove(ApprovalRequest $oldRequest){

    }

    public function afterApprove(ApprovalRequest $oldRequest, ApprovalRequest $newRequest){

    }

    public function beforeReject(ApprovalRequest $oldRequest){

    }

    public function afterReject(ApprovalRequest $oldRequest, ApprovalRequest $newRequest){

    }

    public function beforeCancel(ApprovalRequest $oldRequest){

    }

    public function afterCancel(ApprovalRequest $oldRequest, ApprovalRequest $newRequest){

    }

    public function afterRequestApproved(ApprovalRequest $oldRequest, ApprovalRequest $newRequest){

    }
}
