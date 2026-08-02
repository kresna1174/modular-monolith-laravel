<?php

namespace Core\Approval\Workflow\Interfaces;

use Core\Approval\Models\ApprovalRequest;

interface ApprovalWorkflowInterface {

    public function setRequest(ApprovalRequest $approvalRequest);
    public function initStatus();
    public function ongoingStatus();
    public function approvedStatus();
    public function rejectedStatus();
    public function canceledStatus();
    public function start();
    public function resubmit();
    public function commentAction(array $comment);
    public function action(int $status, string $notes, array $comment);
    public function approve(string $notes, array $comment, bool $force);
    public function reject(string $notes, array $comment, bool $force);
    public function cancel(string $notes, array $comment,  bool $force);
    public function beforeAction(string $action, ApprovalRequest $approvalRequest);
    public function afterAction(string $action, ApprovalRequest $oldApprovalRequest, ApprovalRequest $newApprovalRequest);
}