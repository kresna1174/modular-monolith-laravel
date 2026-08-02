<?php

namespace Core\Approval\Workflow;

use Core\Approval\Models\ApprovalRequest;
use Core\Approval\Models\ApprovalRequestNode;
use Core\Approval\Workflow\Interfaces\ApprovalWorkflowInterface;
use Core\Auth;
use Core\Exceptions\ApprovalWorkflowException;

class ApprovalWorkflowRejectBackOneStep extends ApprovalWorkflow implements ApprovalWorkflowInterface{

    protected $approvalStatus;
    protected $request;

    public function reject(string $notes) {
        $oldRequest = clone $this->request;
        $this->beforeAction('reject', $oldRequest);

        if (Auth::user()->isSuperAdmin()) {
            $this->request->approval_status_from = $this->request->approval_status;
            $this->request->approval_status = $this->rejectedStatus();
            $this->request->approval_status_to = $this->request->approval_status;
            $this->request->status_updated_at = date('Y-m-d H:i:s');
            $this->request->status_updated_by = Auth::user()->id;
            $this->request->updated_by = Auth::user()->id;
            $this->request->status = ApprovalRequest::STATUS_REJECTED;
            $this->request->is_approved_by_admin = 1;
            $this->request->admin_notes = $notes;
        } else {        
            $currentNode = $this->request->currentNode();
            
            if (!$currentNode->isApprover()) {
                throw new ApprovalWorkflowException($this->request, ApprovalWorkflowException::ERR004);
            }

            $currentNode->status = ApprovalRequestNode::STATUS_REJECTED;
            $currentNode->notes = $notes;
            $currentNode->approved_at = date('Y-m-d H:i:s');
            $currentNode->approved_by = Auth::user()->id;
            $currentNode->updated_by = Auth::user()->id;
            $currentNode->save();            

            $prevNode = $currentNode->prevNode();

            if ($prevNode) {
                $prevNode->status = ApprovalRequestNode::STATUS_PENDING;                
                $prevNode->approved_at = date('Y-m-d H:i:s');
                $prevNode->approved_by = Auth::user()->id;
                $prevNode->updated_by = Auth::user()->id;
                $prevNode->save(); 

                $this->request->approval_node_id = $prevNode->id;
            } else {            
                $this->request->approval_status_from = $this->request->approval_status;
                $this->request->status_updated_at = date('Y-m-d H:i:s');
                $this->request->status_updated_by = Auth::user()->id;
                $this->request->updated_by = Auth::user()->id;
                $this->request->approval_status = $this->rejectedStatus();
                $this->request->approval_status_to = $this->request->approval_status;
                $this->request->status = ApprovalRequest::STATUS_REJECTED;         
            }               
        }
        
        $this->request->save();

        $this->afterAction('reject', $oldRequest, $this->request);
    }
}