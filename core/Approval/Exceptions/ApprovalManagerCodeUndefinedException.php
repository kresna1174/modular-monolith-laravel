<?php

namespace Core\Approval\Exceptions;

class ApprovalManagerCodeUndefinedException extends \Exception {

    protected $class;
    protected $key;
    protected $message;

    public function __construct($code)
    {
        $this->message = 'Undefined approval code :'.$code;
    }
}