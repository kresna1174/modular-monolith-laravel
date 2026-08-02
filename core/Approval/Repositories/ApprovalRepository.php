<?php

namespace Core\Approval\Repositories;

use Core\Approval\Models\ApprovalRequestNode;
use Core\Approval\Repositories\ApprovalRequestNodeRepository;
use Core\Approval\Repositories\ApprovalRequestRepository;
use Core\QueryHelper;

class ApprovalRepository {

    protected $approvalRequestRepository;
    protected $approvalRequestNodeRepository;

    const COPY_ALL = 1;
    const COPY_RESPONDED = 2;

    public function __construct(ApprovalRequestRepository $approvalRequestRepository, ApprovalRequestNodeRepository $approvalRequestNodeRepository)
    {
        $this->approvalRequestRepository = $approvalRequestRepository;
        $this->approvalRequestNodeRepository = $approvalRequestNodeRepository;
    }

    public function create(string $code, string $ref, int $refId, array $nodes, string $status) {
        $approvalRequest = $this->approvalRequestRepository->store([
            'approval_code' => $code,
            'ref' => $ref,
            'ref_id' => $refId,
            'approval_status' => $status
        ]);

        foreach ($nodes as $node) {
            $node['approval_request_id'] = $approvalRequest->id;
            $this->approvalRequestNodeRepository->store($node);
        }

        return $approvalRequest;
    }

    public function copy($from, $to, $copy = null)
    {
        $approvalRequestSource = $this->find($from['code'], $from['ref'], $from['ref_id']);
        $approvalRequest = $this->approvalRequestRepository->store([
            'approval_code' => $to['code'],
            'ref' => $to['ref'],
            'ref_id' => $to['ref_id'],
            'approval_status_from' => $approvalRequestSource->approval_status_from,
            'approval_status_to' => $approvalRequestSource->approval_status_to,
            'approval_status' => $approvalRequestSource->approval_status,
            'is_approved_by_admin' => $approvalRequestSource->is_approved_by_admin,
            'admin_notes' => $approvalRequestSource->admin_notes,
            'status' => $approvalRequestSource->status,
            'status_updated_at' => $approvalRequestSource->status_updated_at,
            'status_updated_by' => $approvalRequestSource->status_updated_by
        ]);

        if ($copy == self::COPY_RESPONDED) {
            $nodes = $approvalRequestSource->approvalRequestNode()->where('status', '!=', ApprovalRequestNode::STATUS_PENDING)->get();
        } else {
            $nodes = $approvalRequestSource->approvalRequestNode;
        }

        foreach ($nodes as $node) {
            $this->approvalRequestNodeRepository->store([
                'approval_request_id' => $approvalRequest->id,
                'user_type' => $node->user_type,
                'user_id' => $node->user_id,
                'type' => $node->type,
                'type_seq' => $node->type_seq,
                'status' => $node->status,
                'notes' => $node->notes,
                'approved_at' => $node->approved_at,
                'approved_by' => $node->approved_by
            ]);
        }

        return $approvalRequest;
    }

    public function addNode(string $code, string $ref, int $refId, array $node)
    {
        $approvalRequest = $this->findOrFail($code, $ref, $refId);

        $node['approval_request_id'] = $approvalRequest->id;
        $this->approvalRequestNodeRepository->store($node);
        return $approvalRequest;
    }

    public function updateNode(string $code, string $ref, int $refId, array $nodes)
    {
        $approvalRequest = $this->findOrFail($code, $ref, $refId);
        $exclude = [];

        foreach ($nodes as $node) {
            if (!empty($node['id'])) {
                $exclude[] = $node['id'];
            }
        }

        $this->approvalRequestNodeRepository->destoryByApprovalRequestId($approvalRequest->id, $exclude);

        foreach ($nodes as $node) {
            if (empty($node['id'])) {
                $node['approval_request_id'] = $approvalRequest->id;
                $this->approvalRequestNodeRepository->store($node);
            } else {
                $this->approvalRequestNodeRepository->updateByid($node['id'], $node);
            }
        }
        return $approvalRequest;
    }

    public function find(string $code, string $ref, int $refId) {
        $result = $this->approvalRequestRepository->baseQuery()->where('approval_code', $code)
            ->where('ref', $ref)
            ->where('ref_id', $refId)
            ->orderBy('id', 'desc')
            ->first();

        return $result;
    }

    public function findOrFail(string $code, string $ref, int $refId) {
        $result = $this->approvalRequestRepository->baseQuery()->where('approval_code', $code)
            ->where('ref', $ref)
            ->where('ref_id', $refId)
            ->orderBy('id', 'desc')
            ->firstOrFail();

        return $result;
    }

    public function findFirstNode(int $approvalRequestId) {
        $result = $this->approvalRequestNodeRepository->baseQuery()->select([
            'approval_request_node.*',
            'adm_user.complete_name as adm_user_complete_name',
            'adm_user.user_name as adm_user_user_name',
            'adm_pos.pos_name as adm_pos_pos_name'
        ])->where('approval_request_id', $approvalRequestId)
            ->orderBy('id', 'asc')
            ->first();

        return $result;
    }

    public function lastNode(int $approvalRequestId) {
        $result = $this->approvalRequestNodeRepository->baseQuery()->select([
            'approval_request_node.*',
            'adm_user.complete_name as adm_user_complete_name',
            'adm_user.user_name as adm_user_user_name',
            'adm_pos.pos_name as adm_pos_pos_name'
        ])->where('approval_request_id', $approvalRequestId)
            ->orderBy('id', 'DESC')
            ->first();

        return $result;
    }

    public function getNode(int $approvalRequestId, $orderBy = ['approval_request_node.id' => 'asc'])
    {
        $querySet = $this->approvalRequestNodeRepository->baseQuery();
        $querySet->select(QueryHelper::buildSelect([
            'approval_request_node.*',
            ['adm_user', ['complete_name']],
            ['adm_user', ['user_name']],
            ['adm_pos', ['pos_name']]
        ]));

        foreach ($orderBy as $field => $sort) {
            $querySet->orderBy($field, $sort);
        };

        $result = $querySet->where('approval_request_id', $approvalRequestId)
            ->get();
        return $result;
    }

    public function currentNode(int $approvalRequestId)
    {
        $querySet = $this->approvalRequestNodeRepository->baseQuery();
        $querySet->select(QueryHelper::buildSelect([
            'approval_request_node.*',
            ['adm_user', ['complete_name']],
            ['adm_user', ['user_name']],
            ['adm_pos', ['pos_name']]
        ]));

        $result = $querySet->where('approval_request_id', $approvalRequestId)->where('status', ApprovalRequestNode::STATUS_PENDING)->first();

        return $result;
    }
}
