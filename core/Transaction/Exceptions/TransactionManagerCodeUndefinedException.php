<?php

namespace Core\Transaction\Exceptions;

class TransactionManagerCodeUndefinedException extends \Exception {

    protected $class;
    protected $key;
    protected $message;

    public function __construct($code)
    {
        $this->message = 'Undefined transaction code :'.$code;
    }
}