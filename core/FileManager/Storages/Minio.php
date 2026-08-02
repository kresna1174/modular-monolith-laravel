<?php

namespace Core\FileManager\Storages;

use App\Models\LogUploadFile;
use Core\FileManager\Storages\Interfaces\FileManagerStorageInterface;
use Aws\S3\S3Client;
use Core\FileManager\Base64File;
use Core\FileManager\File;
use Illuminate\Support\Facades\Http;
use Throwable;

class Minio implements FileManagerStorageInterface {

    protected $client;
    protected $bucket;
    protected $expiredDownloadUrl;

    public function __construct(array $props = [])
    {
        $this->client = new S3Client($props['config']);
        $this->bucket = $props['bucket'];
        $this->expiredDownloadUrl = $props['expired_download_url'];
    }

    public function saveFile(File $file, string $savedTo) {
        $this->upload($file,$savedTo);        
    }

    public function upload(File $file, string $savedTo) {
        try {
            $this->client->putObject([
                'Bucket' => $this->bucket,
                'Key'    => $savedTo,
                'SourceFile' => $file->path,
                'ContentType' => $file->mimeType()
            ]);

            LogUploadFile::create([
                'file_name' => $file->name,
                'file_path' => $savedTo,
                'disk' => 's3',
                'file_size' => $file->size(),
                'mime_type' => $file->mimeType(),
                'status' => 'success',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'uploaded_at' => now(),
            ]);
        } catch (\Exception $e) {
            LogUploadFile::create([
                'file_name' => $file->name,
                'file_path' => $savedTo,
                'disk' => 's3',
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
    
    public function uploadBase64(Base64File $file, string $savedTo) {
        return $this->client->putObject([
            'Bucket' => $this->bucket,
            'Key'    => $savedTo,
            'Body' => $file->content,
            'ContentType' => $file->mimeType()
        ]);
    }

    public function delete(string $key) {
        return $this->client->deleteObject([
            'Bucket' => $this->bucket,
            'Key'    => $key
        ]);
    }

    public function move(string $from, string $to) {
        if ($this->fileExists($to)) {
            return true;
        }

        if (!$this->fileExists($from)) {
            return false;
        }

        if ($from != $to) {
            $this->client->copyObject([
                'Bucket' => $this->bucket,
                'Key'    => $to,
                'CopySource' => $this->bucket.'/'.$from
            ]);

            $this->client->deleteObject([
                'Bucket' => $this->bucket,
                'Key'    => $from
            ]);
        }

        return true;
    }

    public function getUri(string $key) {
        $cmd = $this->client->getCommand('GetObject', [
            'Bucket' => $this->bucket,
            'Key' => $key
        ]);
        
        $request = $this->client->createPresignedRequest($cmd, $this->expiredDownloadUrl);
        
        return $request->getUri();
    }

    public function fileExists(string $key)
    {
        $uri = $this->getUri($key);
        $response = Http::get($uri);
        
        if ($response->successful()) {
            return true;
        }

        return false;
    }

    public function getAllFiles(?string $prefix = null): array
    {
        $files = [];

        $params = [
            'Bucket'  => $this->bucket,
            'MaxKeys' => 1000,
        ];

        if ($prefix) {
            $params['Prefix'] = rtrim($prefix, '/') . '/';
        }

        do {
            $result = $this->client->listObjectsV2($params);

            if (!empty($result['Contents'])) {
                foreach ($result['Contents'] as $object) {
                    if (str_ends_with($object['Key'], '/')) {
                        continue;
                    }

                    $files[] = $object['Key'];
                }
            }

            if (!empty($result['IsTruncated'])) {
                $params['ContinuationToken'] = $result['NextContinuationToken'];
            } else {
                break;
            }

        } while (true);

        return $files;
    }

    public function getContent(string $file)
    {
        return $this->client->getObject([
            'Bucket' => $this->bucket,
            'Key'    => $file
        ])['Body']->getContents();
    }

    public function saveToLocal(string $key, string $localPath): void
    {
        if (!is_dir(dirname($localPath))) {
            mkdir(dirname($localPath), 0755, true);
        }

        $this->client->getObject([
            'Bucket' => $this->bucket,
            'Key'    => $key,
            'SaveAs'=> $localPath,
        ]);
    }
}