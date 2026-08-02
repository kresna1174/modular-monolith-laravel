<?php

namespace Core\Approval\Repositories;

use Core\Approval\Models\ApprovalRequest;
use Core\Repositories\Interfaces\RepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;

class ApprovalRequestRepository extends ResourceManagerRepository implements RepositoryInterface, ResourceManagerRepositoryInterface
{
    public function model() {
        return new ApprovalRequest();
    }

    protected function setStoreData(array $data) {
        $data = parent::setStoreData($data);        
        if (empty($data['is_approved_by_admin'])) {
            $data['is_approved_by_admin'] = 0;
        }

        if (empty($data['status'])) {
            $data['status'] = ApprovalRequest::STATUS_PENDING;
        }

        if (empty($data['approval_node_id'])) {
            $data['approval_node_id'] = 0;
        }

        return $data;
    }
}