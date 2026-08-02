<?php

namespace Core\CommentHistory\Exceptions;

use Core\CommentHistory\Transactions\CommentHistoryTransaction;

class CommentHistoryTransactionException extends \Exception {

    const ERR001 = 'transaction_not_exist';
    const ERR002 = 'invalid_response_comment';    
    protected $class;
    protected $key;
    protected $message;

    public function __construct(CommentHistoryTransaction $commentHistoryTransaction, $errorType = null)
    {
        switch($errorType) {
            case self::ERR001:
                $this->message = 'Comment History don\'t have transaction';
                break;
            case self::ERR002:
                $this->message = 'Comment History can\'t find any pending comment';
                break;
        }
    }
}