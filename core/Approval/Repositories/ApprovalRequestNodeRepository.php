<?php

namespace Core\Approval\Repositories;

use App\Models\AdmUser;
use Core\Approval\Models\ApprovalRequestNode;
use Core\Repositories\Interfaces\RepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ApprovalRequestNodeRepository extends ResourceManagerRepository implements RepositoryInterface, ResourceManagerRepositoryInterface
{
    public function model() {
        return new ApprovalRequestNode();
    }    

    public function baseQuery() {
        return $this->model()->query()
            ->leftJoin('adm_user', 'adm_user.id', '=', 'approval_request_node.user_id')
            ->leftJoin('adm_pos', 'adm_pos.pos_id', '=', 'approval_request_node.pos_id');
    }
    
    public function destoryByApprovalRequestId(int $approvalRequestId, array $exclude = null)
    {
        $querySet = $this->model()->where('approval_request_id', $approvalRequestId);

        if ($exclude) {
            $querySet->whereNotIn('id', $exclude);
        }
        return $querySet->delete();
    }

    public function updateByid(int $id, array $data)
    {
        $data = $this->setUpdateData($data);
        return $this->model()->where('id', $id)->update($data);
    }

    protected function setStoreData(array $data) {
        $data = parent::setStoreData($data);

        if (empty($data['status'])) {
            $data['status'] = ApprovalRequestNode::STATUS_PENDING;
        }

        if (!empty($data['user_id'])) {
            $user = AdmUser::find($data['user_id']);            
            if (!$user) {
                throw new ModelNotFoundException('User selected as node not found');
            }
            $data['pos_id'] = $user->mainPosition->pos_id;
        }

        return $data;
    }

    protected function setUpdateData(array $data) {
        $data = parent::setUpdateData($data);

        if (!empty($data['user_id'])) {
            $user = AdmUser::find($data['user_id']);            
            if (!$user) {
                throw new ModelNotFoundException('User selected as node not found');
            }
            $data['pos_id'] = $user->mainPosition->pos_id;
        }

        return $data;    
    }
}