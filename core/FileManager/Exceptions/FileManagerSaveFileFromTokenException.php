<?php

namespace Core\FileManager\Exceptions;

class FileManagerSaveFileFromTokenException extends \Exception {

    protected $class;
    protected $key;
    protected $message;

    public function __construct($data)
    {
        $this->message = 'Failed move file from '.$data->file_path. ' to '.$data->target_path;
    }
}