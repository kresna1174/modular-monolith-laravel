<?php

namespace Core\Approval;

use Core\Approval\Exceptions\ApprovalWorkflowException;
use Core\Approval\Models\ApprovalRequest;
use Core\Approval\Models\ApprovalRequestNode;
use Core\Auth;
use Core\CommentHistory\CommentHistoryManager;
use Core\Models\EnumModel;
use Illuminate\Database\Eloquent\Model;

class ApprovalManager
{
    const TYPE_APPROVER = 1;

    protected $config;

    protected $code;

    protected $transaction;

    protected $commentHistoryManager;

    protected $transId;

    public function __construct(array $config, CommentHistoryManager $commentHistoryManager)
    {
        $this->config = $config;
        $this->commentHistoryManager = $commentHistoryManager;
    }

    public function init(string $code, Model $transaction)
    {
        $this->code = $code;
        $this->transaction = $transaction;

        return $this;
    }

    public function setTransId($transId)
    {
        $this->transId = $transId;
        $this->config['transId'] = $this->transId;

        return $this;
    }

    public function create(array $nodes, bool $sanitize = true, string $sortDirection = 'asc')
    {
        if ($sanitize) {
            $nodes = $this->sanitizeNodes($nodes, $sortDirection);
        }

        $ref = get_class($this->transaction);
        $refId = $this->transaction->getKey();

        $approvalRepository = app()->make($this->config['repository']);
        $approvalRequest = $approvalRepository->find($this->code, $ref, $refId);

        if ($approvalRequest && $approvalRequest->isActive()) {
            throw new ApprovalWorkflowException($approvalRequest, ApprovalWorkflowException::ERR003);
        }

        $workflow = new $this->config['workflow']($this->config, $this->commentHistoryManager);

        $result = $approvalRepository->create($this->code, $ref, $refId, $nodes, $workflow->initStatus());
        $workflow->setRequest($result);

        return $workflow;
    }

    public function copy($code, Model $transaction, $copy = null)
    {
        $ref = get_class($this->transaction);
        $refId = $this->transaction->getKey();

        $sourceRef = get_class($transaction);
        $sourceRefId = $transaction->getKey();

        $approvalRepository = app()->make($this->config['repository']);
        $approvalRequest = $approvalRepository->find($this->code, $ref, $refId);

        if ($approvalRequest && $approvalRequest->isActive()) {
            throw new ApprovalWorkflowException($approvalRequest, ApprovalWorkflowException::ERR003);
        }

        $result = $approvalRepository->copy([
            'code' => $code,
            'ref' => $sourceRef,
            'ref_id' => $sourceRefId,
        ], [
            'code' => $this->code,
            'ref' => $ref,
            'ref_id' => $refId,
        ], $copy);
        $workflow = new $this->config['workflow']($this->config, $this->commentHistoryManager);
        $workflow->setRequest($result);

        return $workflow;
    }

    public function revert($autoStart = false)
    {
        $ref = get_class($this->transaction);
        $refId = $this->transaction->getKey();
        $approvalRepository = app()->make($this->config['repository']);
        $approvalRequest = $approvalRepository->find($this->code, $ref, $refId);
        $workflow = new $this->config['workflow']($this->config, $this->commentHistoryManager);
        $workflow->setRequest($approvalRequest);

        $workflow->revert();

        if ($autoStart) {
            $workflow->start();
        }

        return $workflow;
    }

    public function updateCurrentNode(?ApprovalRequestNode $node = null)
    {
        $ref = get_class($this->transaction);
        $refId = $this->transaction->getKey();
        $approvalRepository = app()->make($this->config['repository']);
        $approvalRequest = $approvalRepository->find($this->code, $ref, $refId);
        $node ??= $approvalRequest->currentNode();

        if ($node && $node->approval_request_id != $approvalRequest->id) {
            throw new ApprovalWorkflowException($approvalRequest, ApprovalWorkflowException::ERR004);
        }

        $approvalRequest->updateCurrentNode($node);
    }

    public function updateNode(array $nodes, $force = false, bool $sanitize = true, string $sortDirection = 'asc')
    {
        if ($sanitize) {
            $nodes = $this->sanitizeNodes($nodes, $sortDirection);
        }
        $ref = get_class($this->transaction);
        $refId = $this->transaction->getKey();
        $approvalRepository = app()->make($this->config['repository']);
        $approvalRequest = $approvalRepository->find($this->code, $ref, $refId);

        if (! $approvalRequest) {
            throw new ApprovalWorkflowException($approvalRequest, ApprovalWorkflowException::ERR005);
        }

        if ($approvalRequest && ! $approvalRequest->isPending() && ! $force) {
            throw new ApprovalWorkflowException($approvalRequest, ApprovalWorkflowException::ERR001);
        }

        $workflow = new $this->config['workflow']($this->config, $this->commentHistoryManager);

        $result = $approvalRepository->updateNode($this->code, $ref, $refId, $nodes);
        $workflow->setRequest($result);
        $this->updateCurrentNode();

        return $workflow;
    }

    public function addNode(array $node, $force = false)
    {
        $ref = get_class($this->transaction);
        $refId = $this->transaction->getKey();
        $approvalRepository = app()->make($this->config['repository']);
        $approvalRequest = $approvalRepository->find($this->code, $ref, $refId);

        if (! $approvalRequest) {
            throw new ApprovalWorkflowException($approvalRequest, ApprovalWorkflowException::ERR005);
        }

        if ($approvalRequest && ! $approvalRequest->isPending() && ! $force) {
            throw new ApprovalWorkflowException($approvalRequest, ApprovalWorkflowException::ERR001);
        }

        $approvalRepository->addNode($this->code, $ref, $refId, $node);
        $this->updateCurrentNode();

        return $this;
    }

    public function resubmit($createNewRequst = false, $nodes = [], $setOngoingToCancel = false, $autoStart = true, bool $sanitize = true, string $sortDirection = 'asc')
    {
        if ($sanitize) {
            $nodes = $this->sanitizeNodes($nodes, $sortDirection);
        }
        $ref = get_class($this->transaction);
        $refId = $this->transaction->getKey();

        $approvalRepository = app()->make($this->config['repository']);
        $approvalRequest = $approvalRepository->find($this->code, $ref, $refId);
        $workflow = new $this->config['workflow']($this->config, $this->commentHistoryManager);
        $workflow->setRequest($approvalRequest);

        if ($setOngoingToCancel) {
            $approvalRequest->approval_status_from = $approvalRequest->approval_status;
            $approvalRequest->approval_status = $workflow->canceledStatus();
            $approvalRequest->approval_status_to = $approvalRequest->approval_status;
            $approvalRequest->status_updated_at = date('Y-m-d H:i:s');
            $approvalRequest->status_updated_by = Auth::user()->id;
            $approvalRequest->updated_by = Auth::user()->id;
            $approvalRequest->status = ApprovalRequest::STATUS_CANCELED;
            $approvalRequest->save();
        }

        if (! in_array($approvalRequest->status, [ApprovalRequest::STATUS_CANCELED, ApprovalRequest::STATUS_REJECTED, ApprovalRequest::STATUS_PENDING, ApprovalRequest::STATUS_ONGOING])) {
            throw new ApprovalWorkflowException($approvalRequest, ApprovalWorkflowException::ERR002);
        }

        if ($createNewRequst) {
            if (empty($nodes)) {
                foreach ($approvalRequest->approvalRequestNode as $approvalRequestNode) {
                    $nodes[] = [
                        'user_type' => $approvalRequestNode->user_type,
                        'user_id' => $approvalRequestNode->user_id,
                        'pos_id' => $approvalRequestNode->pos_id,
                        'type' => $approvalRequestNode->type,
                        'type_seq' => $approvalRequestNode->type_seq,
                    ];
                }
            }
            $approvalRequest->save();

            $result = $approvalRepository->create($approvalRequest->approval_code, $approvalRequest->ref, $approvalRequest->ref_id, $nodes, $workflow->initStatus());
            $workflow->setRequest($result);
            if ($autoStart) {
                $workflow->start();
            }

            return $workflow;
        } else {
            $workflow->setRequest($approvalRequest);
            $workflow->resubmit();

            return $workflow;
        }
    }

    public function workflow()
    {
        $ref = get_class($this->transaction);
        $refId = $this->transaction->getKey();

        $workflow = new $this->config['workflow']($this->config, $this->commentHistoryManager);
        $approvalRepository = app()->make($this->config['repository']);
        $result = $approvalRepository->find($this->code, $ref, $refId);

        if ($result) {
            $workflow->setRequest($result);

            return $workflow;
        }
    }

    public function enumApproverType()
    {
        $approverType = $this->config['approverType'] ?? [self::TYPE_APPROVER => 'Approver'];

        return new EnumModel($approverType);
    }

    private function sanitizeNodes(array $nodes, string $sortDirection = 'asc'): array
    {
        $sortDirection = strtolower($sortDirection) === 'desc' ? 'desc' : 'asc';

        return collect($nodes)->sortBy([
            ['type', $sortDirection],
            ['type_seq', $sortDirection],
        ])->map(function ($node) {

            return $node;
        })->values()->toArray();
    }
}
