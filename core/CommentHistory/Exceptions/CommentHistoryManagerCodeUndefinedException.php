<?php

namespace Core\Approval\Exceptions;

class CommentHistoryManagerCodeUndefinedException extends \Exception {

    protected $class;
    protected $key;
    protected $message;

    public function __construct($code)
    {
        $this->message = 'Undefined comment history code :'.$code;
    }
}