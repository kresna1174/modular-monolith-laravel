<?php

namespace Core\FileManager;

use Illuminate\Support\Str;
use finfo;

class Base64File extends File {

    public $name;
    public $content;
    protected $fileManager;

    public function __construct(string $file, $name = null)
    {
        $this->content = base64_decode($file);
        $this->name = $name ?? $this->generateName();
        $this->fileManager = new FileManager(config('params.fileManager'));
    }

    public function generateName() {        
        $extension = $this->extension();
        $name = Str::random(25);
        if ($extension) {
            $name .= '.'.$extension;
        }

        return $name;
    }

    public function extension() {
        $mimeType = $this->mimeType();
        $extension = explode('/', $mimeType)[1] ?? null;
        return $extension;
    }

    public function type()
    {
        return 'file';
    }

    public function mimeType()
    {
        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $fileInfo->buffer($this->content);
        return $mimeType;
    }

    public function size()
    {
        return strlen($this->content);
    }

    public function imagesize() {
        $uri = 'data://application/octet-stream;base64,' . base64_encode($this->content);
        return getimagesize($uri);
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
}