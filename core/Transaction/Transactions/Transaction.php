<?php

namespace Core\Transaction\Transactions;

use Core\Approval\ApprovalManager;
use Core\CommentHistory\CommentHistoryManager;
use Core\Models\EnumModel;
use Illuminate\Database\Eloquent\Model;

class Transaction {

    protected $config;
    protected $commentHistoryManager;    
    protected $approvalManager;
    protected $transId;
    
    public function __construct(array $config, CommentHistoryManager $commentHistoryManager, ApprovalManager $approvalManager = null)
    {
        $this->config = $config;
        $this->commentHistoryManager = $commentHistoryManager;        
        $this->approvalManager = $approvalManager;
    }

    public function setTransId(string $transId)
    {
        $this->transId = $transId;
        return $this;
    }

    public function commentHistory(Model $transaction = null)
    {
        $commentHistory = $this->commentHistoryManager->init($this->config['code'], $transaction);
        
        if ($this->transId) {
            $commentHistory->setTransId($this->transId);
        }

        return $commentHistory;
    }

    public function approval(Model $transaction)
    {
        $approvalManager = $this->approvalManager->init($this->config['code'], $transaction);
        
        if ($this->transId) {
            $approvalManager->setTransId($this->transId);
        }

        return $approvalManager;
    }

    public function enumApproverType()
    {
        return $this->approvalManager->enumApproverType();
    }

    public function enumActivity() {
        return new EnumModel($this->config['activity']);
    }

    public function enumResponse() {
        return new EnumModel($this->config['response']);
    }
}