<?php
namespace Core\CommentHistory\Transactions;

use App\Models\AdmUser;
use App\Models\VndHeader;
use App\Models\VndUser;
use App\Services\Interfaces\FileManagerServiceInterface;
use Core\CommentHistory\Exceptions\CommentHistoryTransactionException;
use Core\Auth;
use Core\CommentHistory\Repositories\CommentHistoryRepository;
use Core\CommentHistory\Transactions\Interfaces\CommentHistoryTransactionInterface;
use Illuminate\Database\Eloquent\Model;

class CommentHistoryTransaction implements CommentHistoryTransactionInterface {
    
    const RESPONDER_TYPE_POSITION = 'pos';
    const RESPONDER_TYPE_USER = 'user';

    protected $code;
    protected $config;
    protected $transaction;
    protected $fileManagerService;
    protected $commentHistoryRepository;
    protected $transId;

    public function __construct(string $code, CommentHistoryRepository $commentHistoryRepository, Model $transaction = null)
    {
        $this->code = $code;
        $this->fileManagerService = app()->make(FileManagerServiceInterface::class);         
        $this->commentHistoryRepository = $commentHistoryRepository;
        $this->transaction = $transaction;
    }

    public function setTansaction(Model $transaction) 
    {
        $this->transaction = $transaction;
    }

    public function setTransId($transId)
    {
        $this->transId = $transId;
    }

    public function transId() 
    {        
        return $this->transId ?? $this->code.'.'.$this->transaction->getKey();
    }

    public function get() 
    {
        $this->isTransactionExist();
        return $this->commentHistoryRepository->getByTransId($this->transId());   
    }

    public function pendingComment()
    {
        $commentHistory = $this->commentHistoryRepository->findPendingComment($this->transId());
        return $commentHistory;
    }

    public function addPending(string $activity = null, $responder = null, $responderType = null)
    {                 
        $comment['activity'] = $activity;
        $comment['trans_id'] = $this->transId();     
        
        if ($responder) {            
            if ($responderType == self::RESPONDER_TYPE_POSITION) {
                $comment['pos_id'] = $responder;
            } else {
                $comment['user_id'] = $responder;
            }
        }

        if (!empty($comment['attachment'])) {
            foreach ($comment['attachment'] as $key => $attachment) {
                $savedFile = $this->fileManagerService->saveFileFromToken($attachment['file']);
                $comment['attachment'][$key]['file'] = $savedFile->target_path;
            }
        }

        return $this->commentHistoryRepository->store($comment);
    }

    public function responsePending(array $comment)
    {        
        $commentHistory = $this->commentHistoryRepository->findPendingComment($this->transId());
        
        if (!$commentHistory) {
            throw new CommentHistoryTransactionException($this, CommentHistoryTransactionException::ERR002);
        }

        $resultAttachment = $commentHistory->attachment;       

        if (!empty($comment['attachment'])) {
            foreach ($comment['attachment'] as $key => $attachment) {
                if ($this->fileManagerService->isToken($attachment['file'])) {
                    $savedFile = $this->fileManagerService->saveFileFromToken($attachment['file']);
                    $comment['attachment'][$key]['file'] = $savedFile->target_path;
                }
            }
        }

        $user = Auth::user();
        
        if (empty($comment['user_id'])) {
            $comment['user_id'] = $user->id;            
        }
        
        if (empty($comment['pos_id'])) {
            if ($user instanceof AdmUser) {
                $comment['pos_id'] = $user->mainPosition->pos_id;
            }
        }

        if (empty($comment['user_type'])) {            
            if ($user instanceof VndHeader) {
                $comment['user_type'] = VndUser::TYPE_USER;
            } else {
                $comment['user_type'] = AdmUser::TYPE_USER;
            }
        }

        $comment['code'] = $this->code;
        $comment['ref'] = get_class($this->transaction);
        $comment['ref_id'] = $this->transaction->getKey();

        $update = $this->commentHistoryRepository->update($commentHistory->id, $comment);
        
        if ($update && $resultAttachment) {
            foreach ($resultAttachment as $attachment) {
                $this->fileManagerService->delete($attachment->file);
            }
        }

        return $update;        
    }

    public function copy($transId) {        
        return $this->commentHistoryRepository->copy($transId, $this->transId());
    }

    public function add(string $activity, array $comment) 
    {
        $this->isTransactionExist();
        $comment['code'] = $this->code;
        $comment['ref'] = get_class($this->transaction);
        $comment['ref_id'] = $this->transaction->getKey();
        $comment['activity'] = $activity;
        
        $user = Auth::user();        
        
        if (empty($comment['user_id'])) {
            $comment['user_id'] = $user->id;            
        }

        if (empty($comment['pos_id'])) {
            if ($user instanceof AdmUser) {
                $comment['pos_id'] = $user->mainPosition->pos_id;
            }
        }

        if (empty($comment['user_type'])) {            
            if ($user instanceof VndUser) {
                $comment['user_type'] = VndUser::TYPE_USER;
            } else {
                $comment['user_type'] = AdmUser::TYPE_USER;
            }
        }

        $comment['trans_id'] = $this->transId();        

        if (!empty($comment['attachment'])) {
            foreach ($comment['attachment'] as $key => $attachment) {
                $savedFile = $this->fileManagerService->saveFileFromToken($attachment['file']);
                $comment['attachment'][$key]['file'] = $savedFile->target_path;
            }
        }

        return $this->commentHistoryRepository->store($comment);
    }

    public function addOrUpdate(string $activity, array $comment)
    {
        $ref = get_class($this->transaction);
        $refId = $this->transaction->getKey();
        $commentHistory = $this->commentHistoryRepository->findApprovalComment($this->transId(), $activity, $ref, $refId);
        if ($commentHistory) {
            $resultAttachment = $commentHistory->attachment;       

            if (!empty($comment['attachment'])) {
                foreach ($comment['attachment'] as $key => $attachment) {
                    $savedFile = $this->fileManagerService->saveFileFromToken($attachment['file']);
                    $comment['attachment'][$key]['file'] = $savedFile->target_path;
                }
            }

            $update = $this->commentHistoryRepository->update($commentHistory->id, $comment);
            
            if ($update && $resultAttachment) {
                foreach ($resultAttachment as $attachment) {
                    $this->fileManagerService->delete($attachment->file);
                }
            }

            return $update;
        } else {
            $commentHistory = $this->commentHistoryRepository->findPendingComment($this->transId());
            if ($commentHistory) {
                return $commentHistory->update($comment);
            }

            return $this->add($activity, $comment);
        }
    }

    protected function isTransactionExist() 
    {        
        if ($this->transaction && $this->transaction->getKey()) {
            return true;
        }

        throw new CommentHistoryTransactionException($this, CommentHistoryTransactionException::ERR001);
    }
}