<?php

namespace Core\CommentHistory\Repositories;

use App\Models\AdmUser;
use App\Models\VndUser;
use Core\CommentHistory\Models\CommentHistory;
use Core\QueryHelper;
use Core\Repositories\ResourceManagerRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CommentHistoryRepository extends ResourceManagerRepository
{
    protected $commentHistoryAttachmentRepository;

    public function __construct() 
    {
        $this->commentHistoryAttachmentRepository = new CommentHistoryAttachmentRepository();
    }

    public function model() 
    {
        return new CommentHistory();
    }

    public function baseQuery()
    {
        return $this->model()->query()
            ->select(['comment_history.*', DB::raw('(CASE 
                WHEN comment_history.user_type = \''.VndUser::TYPE_USER.'\' THEN (SELECT name FROM vnd_user WHERE id=comment_history.user_id)
                ELSE (SELECT '.QueryHelper::decryptedQuerySelect('complete_name', 'adm_user', 'complete_name', true).' FROM adm_user WHERE id=comment_history.user_id)
            END) as complete_name'), DB::raw('(CASE
                WHEN comment_history.user_type = \''.VndUser::TYPE_USER.'\' THEN \'Vendor\'
                ELSE (SELECT pos_name FROM adm_pos WHERE pos_id=comment_history.pos_id)
            END) as pos_name')]);            
    }

    public function store(array $params = []) 
    {        
        $result = $this->model()->create($this->setStoreData($params));

        if ($result && !empty($params['attachment'])) {            
            $this->commentHistoryAttachmentRepository->storeCommentHistoryAttachment($result, $params['attachment']);            
        }

        return $result;
    }

    public function update($id, array $params = []) {
        $commentHistory = $this->model()->find($id);
        $result = $commentHistory->update($this->setUpdateData($params));
        
        if ($result) {            
            $this->commentHistoryAttachmentRepository->updateCommentHistoryAttachment($commentHistory, $params['attachment'] ?? []);            
        }

        return $result;
    }

    public function copy($from, $to) {
        $fromComments = CommentHistory::where('trans_id', $from)->orderBy('id', 'ASC')->get();        
        if ($fromComments) {
            $fromComments = $fromComments->toArray();
            $toComments = [];
            foreach ($fromComments as $key => $fromComment) {                
                $toComment = $fromComment;
                unset($toComment['id']);
                $toComment['uuid'] = Str::uuid();
                $toComment['trans_id'] = $to;
                $toComments[] = $toComment;
            }
                    
            if ($toComments) {
                return CommentHistory::insert($toComments);
            }
        }

        return false;
    }

    public function findApprovalComment(string $transId, string $activity, string $ref, string $refId)
    {
        return $this->baseQuery()->where('trans_id', $transId)
            ->where('activity', $activity)
            ->where('ref', $ref)
            ->where('ref_id', $refId)
            ->orderBy('id', 'DESC')
            ->first();    
    }

    public function findPendingComment(string $transId)
    {
        return $this->baseQuery()->where('trans_id', $transId)
            ->whereNull('response')
            ->orderBy('id', 'ASC')            
            ->first();    
    }
    
    public function getByRef(string $ref, string $refId) 
    {
        return $this->baseQuery()->where('ref', $ref)
            ->where('ref_id', $refId)
            ->orderBy('id', 'DESC')
            ->get();
    }

    public function getByTransId(string $trans_id)
    {
        return $this->baseQuery()->where('trans_id', $trans_id)->orderBy('id', 'DESC')->get();
    }

    public function destroyByTransId(string $trans_id)
    {
        return $this->baseQuery()->where('trans_id', $trans_id)->delete();
    }

    protected function setStoreData(array $data) {
        $data = parent::setStoreData($data);

        if (empty($data['user_type'])) {
            $data['user_type'] = AdmUser::TYPE_USER;
        }
        
        if (!empty($data['user_id'])) {
            if ($data['user_type'] == AdmUser::TYPE_USER) {
                $user = AdmUser::find($data['user_id']);            
                if (!$user) {
                    throw new ModelNotFoundException('User selected as reponder not found');
                }
                $data['pos_id'] = $user->mainPosition->pos_id;
            }
        }

        return $data;
    }
}