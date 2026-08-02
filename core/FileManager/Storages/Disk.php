<?php

namespace Core\FileManager\Storages;

use App\Models\LogUploadFile;
use Core\FileManager\Storages\Interfaces\FileManagerStorageInterface;
use Core\FileManager\Base64File;
use Core\FileManager\File;
use Illuminate\Support\Facades\Storage;

use function PHPUnit\Framework\fileExists;

class Disk implements FileManagerStorageInterface {

    protected $client;
    protected $bucket;
    protected $expiredDownloadUrl;

    public function __construct(array $props = [])
    {

    }

    public function upload(File $file, string $savedTo) {
        try {
            Storage::makeDirectory(dirname($savedTo));

            LogUploadFile::create([
                'file_name' => $file->name,
                'file_path' => $savedTo,
                'disk' => 'disk',
                'file_size' => $file->size(),
                'mime_type' => $file->mimeType(),
                'status' => 'success',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'uploaded_at' => now(),
            ]);

            return move_uploaded_file($file->path, storage_path('app/'.$savedTo));
        } catch (\Exception $e) {
            LogUploadFile::create([
                'file_name' => $file->name,
                'file_path' => $savedTo,
                'disk' => 'disk',
                'file_size' => $file->size(),
                'mime_type' => $file->mimeType(),
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'uploaded_at' => now(),
            ]);
        }
    }

    public function saveFile(File $file, string $savedTo) {
        Storage::makeDirectory(dirname($savedTo));        
        return rename($file->path, storage_path('app/'.$savedTo));
    }

    public function uploadBase64(Base64File $file, string $savedTo) {        
        Storage::makeDirectory(dirname($savedTo));
        return Storage::put($savedTo, $file->content);
    }

    public function delete(string $key) {
        return Storage::delete($key);
    }

    public function move(string $from, string $to) {
        if (file_exists(storage_path('app/'.$to))) {
            return true;
        }
                
        if (!file_exists(storage_path('app/'.$from))) {
            return false;
        }
        
        if ($from != $to) {
            Storage::makeDirectory(dirname($to));
            Storage::move($from, $to);
        }

        return true;
    }

    public function getUri(string $key) {
        return storage_path('app/'.$key);
    }

    public function getContent(string $file) {
        return Storage::get($file);
    }

    public function getAllFiles(?string $prefix = null): array
    {
        return Storage::allFiles($prefix);
    }

    public function fileExists(string $file) {
        return file_exists(storage_path('app/'.$file));
    }
}