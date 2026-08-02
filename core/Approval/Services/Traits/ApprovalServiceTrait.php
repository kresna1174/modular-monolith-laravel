<?php

namespace Core\Approval\Services\Traits;

use Core\Approval\Validations\ApprovalValidation;
use Core\Auth;
use Illuminate\Database\Eloquent\ModelNotFoundException;

trait ApprovalServiceTrait 
{
    public function getApproverType()
    {
        return $this->transactionManagerService->enumApproverType()->get();
    }

    public function approval($id)
    {
        $transaction = $this->repository->findOrFail($id);
        $workflow = $this->transactionManagerService->approval($transaction)->workflow();
        
        if (!$workflow) {
            throw new ModelNotFoundException();
        }

        $request = $workflow->getRequest();
        $node = $workflow->getNode();

        $currentNode = $request->currentNode();
        $isRequester = $request->isRequester();
        $isRequestDelegated = $request->isDelegated();
        $isApprover = $currentNode ? $currentNode->isApprover() : false;
        $isApprovalDelegated = $currentNode ? $currentNode->isDelegated() : false;

        return [
            'is_requester' => ($isRequester || $isRequestDelegated),
            'is_approver' => ($isApprover || $isApprovalDelegated),
            'is_super_admin' => Auth::user()->isSuperAdmin(),
            'approval_status' => $request->approval_status,
            'approval_node_id' => $request->approval_node_id,
            'status' => $request->status,        
            'node' => $node
        ];
    }

    public function approvalAction($id, array $params) 
    {        
        $validator = new ApprovalValidation($params);
        $validator->validate();           
        $transaction = $this->repository->findOrFail($id);                             
        $workflow = $this->transactionManagerService->approval($transaction)->workflow();
        return $workflow->commentAction($params['comment']);
    }    
}