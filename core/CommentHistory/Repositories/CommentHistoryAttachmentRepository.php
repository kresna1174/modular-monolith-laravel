<?php

namespace Core\CommentHistory\Repositories;

use Core\CommentHistory\Models\CommentHistory;
use Core\CommentHistory\Models\CommentHistoryAttachment;
use Core\Repositories\ResourceManagerRepository;

class CommentHistoryAttachmentRepository extends ResourceManagerRepository
{
    public function model() {
        return new CommentHistoryAttachment();
    }

    public function storeCommentHistoryAttachment(CommentHistory $commentHistory, $attachments) 
    {
        $data = [];
        
        if (!is_array($attachments)) {
            $attachments = [$attachments];
        }

        foreach ($attachments as $attachment) {
            $attachment['comment_history_id'] = $commentHistory->id;
            $this->store($attachment);
        }
    }

    public function updateCommentHistoryAttachment(CommentHistory $commentHistory, $attachments) 
    {
        $this->destroyByCommentId($commentHistory->id);
        
        if (!empty($attachments)) {
            $this->storeCommentHistoryAttachment($commentHistory, $attachments);
        }
    }

    public function getByCommentId(int $commentId) 
    {
        return $this->baseQuery()->where('comment_history_id')->get();
    }

    public function destroyByCommentId(int $commentId) {
        return $this->model()->where('comment_history_id', $commentId)->delete();
    }
}