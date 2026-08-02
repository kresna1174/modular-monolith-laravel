<?php

namespace Core\Exceptions;

class EnumModelNotFoundKeyException extends \Exception {

    protected $class;
    protected $key;
    protected $message;

    public function __construct($class, $key)
    {
        $this->class = $class;
        $this->key = $key;
        $this->message = 'Can\'t find '.$key.' in data list';
    }
}