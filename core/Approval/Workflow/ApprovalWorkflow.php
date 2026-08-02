<?php

namespace Core\Approval\Workflow;

use Core\Approval\EventListener\ApprovalEventListener;
use Core\Approval\Exceptions\ApprovalWorkflowException;
use Core\Approval\Models\ApprovalRequest;
use Core\Approval\Models\ApprovalRequestNode;
use Core\Approval\Repositories\ApprovalRepository;
use Core\Approval\Workflow\Interfaces\ApprovalWorkflowInterface;
use Core\Auth;
use Core\CommentHistory\CommentHistoryManager;
use Core\CommentHistory\Transactions\CommentHistoryTransaction;

class ApprovalWorkflow implements ApprovalWorkflowInterface {

    protected $responseAction;
    protected $approvalStatus;
    protected $request;
    protected $approvalRepository;
    protected $commentHistoryManager;
    protected $eventListener;
    protected $transId;
    protected $stopOnReject;

    public function __construct(array $config = [], CommentHistoryManager $commentHistoryManager)
    {
        $this->setConfig($config);
        $this->approvalRepository = app()->make(ApprovalRepository::class);
        $this->commentHistoryManager = $commentHistoryManager;
        $this->eventListener = empty($config['eventListener']) ? new ApprovalEventListener($this, $commentHistoryManager) : new $config['eventListener']($this, $commentHistoryManager);
    }

    public function setConfig(array $config = [])
    {
        $this->approvalStatus = $config['approvalStatus'] ?? [];
        $this->responseAction = $config['responseAction'] ?? [];
        $this->transId = $config['transId'] ?? null;
        $this->stopOnReject = $config['stopOnReject'] ?? false;
    }

    public function initStatus()
    {
        return $this->approvalStatus['init'] ?? 'pending';
    }

    public function ongoingStatus()
    {
        return $this->approvalStatus['ongoing'] ?? 'ongoing';
    }

    public function approvedStatus()
    {
        return $this->approvalStatus['approved'] ?? 'approved';
    }

    public function rejectedStatus()
    {
        return $this->approvalStatus['rejected'] ?? 'rejected';
    }

    public function canceledStatus()
    {
        return $this->approvalStatus['canceled'] ?? 'canceled';
    }

    public function setRequest(ApprovalRequest $approvalRequest) {
        $this->request = $approvalRequest;
    }

    public function getRequest()
    {
        return $this->request;
    }

    public function getNode()
    {
        return $this->approvalRepository->getNode($this->request->id);
    }

    public function currentNode()
    {
        return $this->approvalRepository->currentNode($this->request->id);
    }

    public function findFirstNode()
    {
        return $this->approvalRepository->findFirstNode($this->request->id);
    }

    public function lastNode()
    {
        return $this->approvalRepository->lastNode($this->request->id);
    }

    public function start($isAddPendingComment = true)
    {
        if ($this->request->status <> ApprovalRequest::STATUS_PENDING) {
            throw new ApprovalWorkflowException($this->request, ApprovalWorkflowException::ERR003);
        }

        $oldRequest = clone $this->request;
        $this->beforeAction('start', $oldRequest);

        $firstNode = $this->request->firstNode();
        $this->request->approval_node_id = $firstNode->id;
        $this->request->approval_status_from = $this->request->approval_status;
        $this->request->approval_status = $this->ongoingStatus();
        $this->request->approval_status_to = $this->request->approval_status;
        $this->request->status_updated_at = date('Y-m-d H:i:s');
        $this->request->status_updated_by = Auth::user()->id;
        $this->request->status = ApprovalRequest::STATUS_ONGOING;
        $this->request->updated_by = Auth::user()->id;
        $this->request->save();

        $commentHistory = $this->commentHistoryManager->init($this->request->approval_code);
        $commentHistory->setTransId($this->transId());

        if ($isAddPendingComment) {
            if ($firstNode->user_type == ApprovalRequestNode::USER_TYPE_POSITION) {
                $commentHistory->addPending($this->request->approval_code.'.APPROVAL', $firstNode->pos_id, CommentHistoryTransaction::RESPONDER_TYPE_POSITION);
            } else {
                $commentHistory->addPending($this->request->approval_code.'.APPROVAL', $firstNode->user_id);
            }
        }

        $this->afterAction('start', $oldRequest, $this->request);
    }

    public function resubmit()
    {
        $oldRequest = clone $this->request;
        $this->beforeAction('resubmit', $oldRequest);
        $firstNode = $this->request->firstNode();
        $this->request->approval_node_id = $firstNode->id;
        $this->request->approval_status_from = $this->request->approval_status;
        $this->request->status_updated_at = date('Y-m-d H:i:s');
        $this->request->status_updated_by = Auth::user()->id;
        $this->request->updated_by = Auth::user()->id;
        $this->request->approval_status = $this->ongoingStatus();
        $this->request->approval_status_to = $this->request->approval_status;
        $this->request->status = ApprovalRequest::STATUS_ONGOING;
        $this->request->save();

        $this->request->updateNodeStatus(ApprovalRequestNode::STATUS_PENDING);

        $commentHistory = $this->commentHistoryManager->init($this->request->approval_code);
        $commentHistory->setTransId($this->transId());

        if ($firstNode->user_type == ApprovalRequestNode::USER_TYPE_POSITION) {
            $commentHistory->addPending($this->request->approval_code.'.APPROVAL', $firstNode->pos_id, CommentHistoryTransaction::RESPONDER_TYPE_POSITION);
        } else {
            $commentHistory->addPending($this->request->approval_code.'.APPROVAL', $firstNode->user_id);
        }

        $this->afterAction('resubmit', $oldRequest, $this->request);
    }

    public function commentAction(array $comment)
    {
        $status = 0;

        if (!empty($comment['response'])) {
            $status = $this->responseAction[$comment['response']] ?? 0;
        }

        $notes = $comment['notes'] ?? null;
        $this->action($status, $notes, $comment);
    }

    public function action(int $status, string $notes, array $comment = [])
    {
        if ($this->request->status <> ApprovalRequest::STATUS_ONGOING) {
            throw new ApprovalWorkflowException($this->request, ApprovalWorkflowException::ERR002);
        }

        $oldRequest = clone $this->request;
        $this->beforeAction('action', $oldRequest);

        switch($status) {
            case ApprovalRequestNode::STATUS_APPROVED:
                $this->approve($notes, $comment);
                break;
            case ApprovalRequestNode::STATUS_REJECTED:
                $this->reject($notes, $comment);
                break;
            case ApprovalRequestNode::STATUS_CANCELED:
                $this->cancel($notes, $comment);
                break;
            default:
                throw new ApprovalWorkflowException($this->request, ApprovalWorkflowException::ERR004);
        }

        $this->afterAction('action', $oldRequest, $this->request);
    }

    public function actionForce(int $status, string $notes, array $comment = [])
    {
        if ($this->request->status <> ApprovalRequest::STATUS_ONGOING) {
            throw new ApprovalWorkflowException($this->request, ApprovalWorkflowException::ERR002);
        }

        $oldRequest = clone $this->request;
        $this->beforeAction('actionForce', $oldRequest);

        switch($status) {
            case ApprovalRequestNode::STATUS_APPROVED:
                $this->approve($notes, $comment, true);
                break;
            case ApprovalRequestNode::STATUS_REJECTED:
                $this->reject($notes, $comment, true);
                break;
            case ApprovalRequestNode::STATUS_CANCELED:
                $this->cancel($notes, $comment, true);
                break;
        }

        $this->afterAction('actionForce', $oldRequest, $this->request);
    }

    public function _approve(string $notes, array $comment = [], bool $force = false)
    {
        if (Auth::user()->isSuperAdmin() && $force) {
            $this->request->approval_status_from = $this->request->approval_status;
            $this->request->approval_status = $this->approvedStatus();
            $this->request->approval_status_to = $this->request->approval_status;
            $this->request->status_updated_at = date('Y-m-d H:i:s');
            $this->request->status_updated_by = Auth::user()->id;
            $this->request->updated_by = Auth::user()->id;
            $this->request->status = ApprovalRequest::STATUS_APPROVED;
            $this->request->is_approved_by_admin = 1;
            $this->request->admin_notes = $notes;
        } else {
            $currentNode = $this->request->currentNode();

            if (!$currentNode->isApprover() && !Auth::user()->isSuperAdmin() && !$currentNode->isDelegated() && !$this->customPermission()) {
                throw new ApprovalWorkflowException($this->request, ApprovalWorkflowException::ERR004);
            }

            $currentNode->status = ApprovalRequestNode::STATUS_APPROVED;
            $currentNode->notes = $notes;
            $currentNode->approved_at = date('Y-m-d H:i:s');
            $currentNode->approved_by = Auth::user()->id;
            $currentNode->updated_by = Auth::user()->id;
            $currentNode->save();

            $nextNode = $currentNode->nextNode();

            $this->request->approval_status_from = $this->request->approval_status;
            $this->request->status_updated_at = date('Y-m-d H:i:s');
            $this->request->status_updated_by = Auth::user()->id;
            $this->request->updated_by = Auth::user()->id;

            if ($nextNode) {
                $this->request->approval_node_id = $nextNode->id;
                $this->request->approval_status = $this->ongoingStatus();
                $this->request->approval_status_to = $this->request->approval_status;
                $this->request->status = ApprovalRequest::STATUS_ONGOING;
            } else {
                $this->request->approval_status = $this->approvedStatus();
                $this->request->approval_status_to = $this->request->approval_status;
                $this->request->status = ApprovalRequest::STATUS_APPROVED;
            }
        }

        $this->request->save();

        $commentHistory = $this->commentHistoryManager->init($this->request->approval_code, $currentNode);
        $commentHistory->setTransId($this->transId());
        $commentHistory->responsePending($comment);

        $nextNode = $currentNode->nextNode();

        if ($nextNode) {
            if ($nextNode->user_type == ApprovalRequestNode::USER_TYPE_POSITION) {
                $commentHistory->addPending($this->request->approval_code.'.APPROVAL', $nextNode->pos_id, CommentHistoryTransaction::RESPONDER_TYPE_POSITION);
            } else {
                $commentHistory->addPending($this->request->approval_code.'.APPROVAL', $nextNode->user_id);
            }
        }
    }

    public function approve(string $notes, array $comment = [], bool $force = false)
    {
        $oldRequest = clone $this->request;
        $this->beforeAction('approve', $oldRequest);
        $currentNode = $this->request->currentNode();
        $this->_approve($notes, $comment, $force);
        $this->afterAction('approve', $oldRequest, $this->request);

        $nextNode = $currentNode->nextNode();
        if (!$nextNode) {
            $this->afterAction('requestApproved', $oldRequest, $this->request);
        }
    }

    public function _skip(string $notes)
    {
        $currentNode = $this->request->currentNode();
        $currentNode->status = ApprovalRequestNode::STATUS_APPROVED;
        $currentNode->notes = $notes;
        $currentNode->approved_at = date('Y-m-d H:i:s');
        $currentNode->approved_by = Auth::user()->id;
        $currentNode->updated_by = Auth::user()->id;
        $currentNode->save();

        $nextNode = $currentNode->nextNode();

        $this->request->approval_status_from = $this->request->approval_status;
        $this->request->status_updated_at = date('Y-m-d H:i:s');
        $this->request->status_updated_by = Auth::user()->id;
        $this->request->updated_by = Auth::user()->id;

        if ($nextNode) {
            $this->request->approval_node_id = $nextNode->id;
            $this->request->approval_status = $this->ongoingStatus();
            $this->request->approval_status_to = $this->request->approval_status;
            $this->request->status = ApprovalRequest::STATUS_ONGOING;
        } else {
            $this->request->approval_status = $this->approvedStatus();
            $this->request->approval_status_to = $this->request->approval_status;
            $this->request->status = ApprovalRequest::STATUS_APPROVED;
        }

        $this->request->save();

        $commentHistory = $this->commentHistoryManager->init($this->request->approval_code, $currentNode);
        $commentHistory->setTransId($this->transId());
        $pendingComment = $commentHistory->pendingComment();

        if ($pendingComment)
        {
            if ($nextNode) {
                if ($nextNode->user_type == ApprovalRequestNode::USER_TYPE_POSITION) {
                    $pendingComment->pos_id = $nextNode->pos_id;
                    $pendingComment->user_id = null;
                } else {
                    $pendingComment->pos_id = $nextNode->pos_id;
                    $pendingComment->user_id = $nextNode->user_id;
                }

                $pendingComment->save();
            } else {
                $pendingComment->delete();
            }
        }
    }

    public function skip(string $notes)
    {
        $oldRequest = clone $this->request;
        $this->beforeAction('skip', $oldRequest);

        $currentNode = $this->request->currentNode();
        $this->_skip($notes);

        $this->afterAction('skip', $oldRequest, $this->request);
        $nextNode = $currentNode->nextNode();

        if (!$nextNode) {
            $this->afterAction('requestApproved', $oldRequest, $this->request);
        }
    }

    public function _reject(string $notes, array $comment = [], bool $force = false)
    {
        if (Auth::user()->isSuperAdmin() && $force) {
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

            if (!$currentNode->isApprover() && !Auth::user()->isSuperAdmin() && !$currentNode->isDelegated() && !$this->customPermission()) {
                throw new ApprovalWorkflowException($this->request, ApprovalWorkflowException::ERR004);
            }

            $currentNode->status = ApprovalRequestNode::STATUS_REJECTED;
            $currentNode->notes = $notes;
            $currentNode->approved_at = date('Y-m-d H:i:s');
            $currentNode->approved_by = Auth::user()->id;
            $currentNode->updated_by = Auth::user()->id;
            $currentNode->save();

            $this->request->approval_status_from = $this->request->approval_status;
            $this->request->status_updated_at = date('Y-m-d H:i:s');
            $this->request->status_updated_by = Auth::user()->id;
            $this->request->updated_by = Auth::user()->id;
            $this->request->approval_status = $this->rejectedStatus();
            $this->request->approval_status_to = $this->request->approval_status;
            $this->request->status = ApprovalRequest::STATUS_REJECTED;
        }

        $this->request->save();

        if ($comment) {
            $commentHistory = $this->commentHistoryManager->init($this->request->approval_code, $currentNode);
            $commentHistory->setTransId($this->transId());
            $commentHistory->responsePending($comment);

            if (!$this->stopOnReject) {
                $commentHistory->addPending($this->request->approval_code.'.APPROVAL', $this->request->created_by);
            }
        }
    }

    public function reject(string $notes, array $comment = [], bool $force = false)
    {
        $oldRequest = clone $this->request;
        $this->beforeAction('reject', $oldRequest);

        $this->_reject($notes, $comment, $force);

        $this->afterAction('reject', $oldRequest, $this->request);
    }


    public function _cancel(string $notes, array $comment = [], bool $force = false)
    {
        if (Auth::user()->isSuperAdmin() && $force) {
            $this->request->approval_status_from = $this->request->approval_status;
            $this->request->approval_status = $this->canceledStatus();
            $this->request->approval_status_to = $this->request->approval_status;
            $this->request->status_updated_at = date('Y-m-d H:i:s');
            $this->request->status_updated_by = Auth::user()->id;
            $this->request->updated_by = Auth::user()->id;
            $this->request->status = ApprovalRequest::STATUS_CANCELED;
            $this->request->is_approved_by_admin = 1;
            $this->request->admin_notes = $notes;
        } else {
            $currentNode = $this->request->currentNode();

            if (!$currentNode->isApprover() && !Auth::user()->isSuperAdmin() && !$currentNode->isDelegated()) {
                throw new ApprovalWorkflowException($this->request, ApprovalWorkflowException::ERR004);
            }

            $this->request->approval_status_from = $this->request->approval_status;
            $this->request->status_updated_at = date('Y-m-d H:i:s');
            $this->request->status_updated_by = Auth::user()->id;
            $this->request->updated_by = Auth::user()->id;
            $this->request->approval_status = $this->canceledStatus();
            $this->request->approval_status_to = $this->request->approval_status;
            $this->request->status = ApprovalRequest::STATUS_CANCELED;
        }

        $this->request->save();
        $commentHistory = $this->commentHistoryManager->init($this->request->approval_code, $this->request);
        $commentHistory->setTransId($this->transId());
        $commentHistory->addOrUpdate($this->request->approval_code.'.APPROVAL', $comment);
    }

    public function cancel(string $notes, array $comment = [], bool $force = false)
    {
        $oldRequest = clone $this->request;
        $this->beforeAction('cancel', $oldRequest);

        $this->_cancel($notes, $comment, $force);

        $this->afterAction('cancel', $oldRequest, $this->request);
    }

    public function _revert()
    {
        $this->request->revert($this->initStatus());
    }

    public function revert()
    {
        $this->_revert();
    }

    protected function customPermission()
    {
        return true;
    }

    public function beforeAction(string $action, ApprovalRequest $approvalRequest)
    {
        if (method_exists($this->eventListener, 'before'.ucwords($action))) {
            $this->eventListener->{'before'.ucwords($action)}($approvalRequest);
        }
    }

    public function afterAction(string $action, ApprovalRequest $oldApprovalRequest, ApprovalRequest $newApprovalRequest)
    {
        if (method_exists($this->eventListener, 'after'.ucwords($action))) {
            $this->eventListener->{'after'.ucwords($action)}($oldApprovalRequest, $newApprovalRequest);
        }
    }

    protected function transId() {
        return $this->transId ?? $this->request->approval_code.'.'.$this->request->ref_id;
    }
}
