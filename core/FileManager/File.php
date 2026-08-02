<?php

namespace Core\FileManager;


class File {

    public $name;
    public $path;
    protected $fileManager;

    public function __construct(string $path, string $name = null)
    {
        $this->name = $name ?? basename($path);
        $this->path = $path;
        $this->fileManager = new FileManager(config('params.fileManager'));
    }

    public function extension() {
        return pathinfo($this->name, PATHINFO_EXTENSION);
    }

    public function type()
    {
        return filetype($this->path);
    }

    public function mimeType()
    {
        return finfo_file(finfo_open(FILEINFO_MIME_TYPE), $this->path);
    }

    public function size()
    {
        return filesize($this->path);
    }

    public function imagesize() {
        if (is_file($this->path)) {
            return getimagesize($this->path);
        } else {
            return false;
        }
    }

    public function width() {
        return $this->imagesize()[0];
    }

    public function height() {
        return $this->imagesize()[1];
    }

    public function validate($type = 'default') {
        return $this->fileManager->validate($this, $type);
    }

    public function errors() {
        return $this->fileManager->errors();
    }

    public function error(){
        return $this->fileManager->error();
    }
}