<?php

namespace Core\FileManager\Storages\Interfaces;

use Core\FileManager\File;

interface FileManagerStorageInterface {

    public function upload(File $file, string $savedTo);
    public function delete(string $key);
    public function getUri(string $key);
}