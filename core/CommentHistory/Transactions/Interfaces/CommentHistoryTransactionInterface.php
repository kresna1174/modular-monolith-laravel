<?php

namespace Core\CommentHistory\Transactions\Interfaces;

use Illuminate\Database\Eloquent\Model;

interface CommentHistoryTransactionInterface 
{
    public function setTansaction(Model $transaction);
    public function setTransId(string $transId);
    public function transId();
    public function get();
    public function add(string $activity, array $comment);
    public function pendingComment();
    public function addPending(string $activity = null);
    public function responsePending(array $comment);
    public function copy(string $transId);
}