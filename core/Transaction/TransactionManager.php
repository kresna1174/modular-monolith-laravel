<?php

namespace Core\Transaction;

use Core\Approval\ApprovalManager;
use Core\CommentHistory\CommentHistoryManager;
use Core\Transaction\Exceptions\TransactionManagerCodeUndefinedException;
use Core\Transaction\Transactions\Transaction;

class TransactionManager {

    protected $config;
    protected $commentHistoryManager;
    protected $approvalManager;

    public function __construct(
        array $config
    )
    {
        $this->config = $config;
    }

    public function use(string $code)
    {
        if (!in_array($code, array_keys($this->config))) {
            throw new TransactionManagerCodeUndefinedException($code);
        
        }
        $commentHistoryManager = new CommentHistoryManager($this->config[$code]['commentHistoryManager']);       

        $approvalManager = null;
        if (!empty($this->config[$code]['approvalManager'])) {
            $approvalManager = new ApprovalManager($this->config[$code]['approvalManager'], $commentHistoryManager);
        }
           
        $this->config[$code]['code'] = $code;
        return new Transaction($this->config[$code], $commentHistoryManager, $approvalManager);
    }    
}