<?php

namespace Core\FileManager;

use Core\Auth;
use Core\FileManager\Exceptions\FileManagerSaveFileFromTokenException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Throwable;

class FileManager {

    protected $defaultFormFile;
    protected $props;
    protected $storage;
    protected $types;
    protected $prefix;
    protected $tempPath;
    protected $errors;
    protected $protectedUri = [];


    const ERROR_MESSAGE_EXPIRED_TOKEN = 'EXPIRED_TOKEN';

    public function __construct(array $config = null)
    {
        $this->props = $config['props'];
        $this->storage = new $config['storage']($config['props']);
        $this->defaultFormFile = $config['defaultFormFile'];
        $this->types = $config['types'];
        $this->prefix = $config['prefix'] ?? [];
        $this->tempPath = $config['props']['temp_path'];
    }

    public function getStorageType($uri) {
        $parseUri = explode('/', $uri);

        if (count($parseUri) > 1) {
            $type = $parseUri[0];
            $storageType = $this->types[$type] ?? null;
        }

        if (empty($storageType)) {
            foreach ($this->prefix as $prefix => $type) {
                if (str_starts_with($uri, $prefix)) {
                    $storageType = $this->types[$type];
                    break;
                }
            }
        }

        return $storageType;
    }

    public function generateKeyFile(File $file)
    {
        $now = date('YmdHis');
        $fileName = pathinfo($file->name, PATHINFO_FILENAME);
        $fileName = preg_replace('/[\s\-]+/u', '_', $fileName);

        $fileName = strtolower(trim($fileName));
        $fileName = substr($fileName, 0, 150);

        $fileName .= '_' . $now . '_' . Str::random(25) . '.' . $file->extension();
        return $fileName;
    }

    public function upload(File $file, $type = 'default', $temp = false)
    {
        if ($this->validate($file, $type)) {
            $keyFile = $this->generateKeyFile($file);
            $storageType = $this->types[$type];
            $keyPath = $keyFile;
            $tempPath = $this->tempPath;
            $storage = $this->storage;

            if (!empty($storageType['props']['temp_path'])) {
                $tempPath = $storageType['props']['temp_path'];
            }

            if (!empty($storageType['path'])) {
                $keyPath = trim($storageType['path'],'/').'/'.$keyPath;
            }

            if (!empty($storageType['storage'])) {
                $props = $storageType['props'] ?? $this->props;
                $storage = new $storageType['storage']($props);
            }

            $targetPath = false;
            $uploadPath = $keyPath;

            if ($temp) {
                $targetPath = $keyPath;
                $uploadPath = $tempPath.'/'.$keyFile;
            }

            if ($file instanceof Base64File) {
                $storage->uploadBase64($file, $uploadPath);
            } else {
                $storage->upload($file, $uploadPath);
            }

            return [
                'uploaded_token' => $this->generateToken($type, $keyFile, $uploadPath, $targetPath)
            ];
        }

        return false;
    }

    public function protectUri($filePath)
    {
        if (is_array($filePath)) {
            foreach ($filePath as $path) {
                $this->protectUri($path);
            }
        } else {
            $this->protectedUri[] = $filePath;
        }
    }

    public function delete(string $filePath)
    {
        $storage = $this->storage;
        if (!in_array($filePath, $this->protectedUri)) {
            $parsePath = explode('/', $filePath);

            if (count($parsePath) > 1) {
                $type = $parsePath[0];
                $storageType = $this->types[$type] ?? null;

                if (!empty($storageType['storage'])) {
                    $props = $storageType['props'] ?? $this->props;
                    $storage = new $storageType['storage']($props);
                }
            }

            if (!$this->isDummy($type)) {
                $storage->delete($filePath);
            }
        }

        return [
            'file_path' => $filePath
        ];
    }

    public function isToken(string $token)
    {
        try {
            $this->decodeToken($token);
            return true;
        } catch (\Firebase\JWT\ExpiredException $e) {
            throw new BadRequestException('silahkan upload ulang file '.str_replace('-', ' ', $e->getPayload()->type).' anda, gagal upload karena file expired');
        } catch (Throwable $e) {
            return false;
        }
    }

    public function saveFile(File $file, $type = 'default')
    {
        $keyFile = $this->generateKeyFile($file);
        $storageType = $this->types[$type];
        $keyPath = $keyFile;
        $storage = $this->storage;

        if (!empty($storageType['path'])) {
            $keyPath = trim($storageType['path'],'/').'/'.$keyPath;
        }

        if (!empty($storageType['storage'])) {
            $props = $storageType['props'] ?? $this->props;
            $storage = new $storageType['storage']($props);
        }

        $uploadPath = $keyPath;

        $storage->saveFile($file, $uploadPath);

        return ['upload_path' => $uploadPath];
    }

    public function saveGeneratedFile(File $file, $type = 'default')
    {
        $keyFile = $file->name;
        $storageType = $this->types[$type];
        $keyPath = $keyFile;
        $storage = $this->storage;

        if (!empty($storageType['path'])) {
            $keyPath = trim($storageType['path'],'/').'/'.$keyPath;
        }

        if (!empty($storageType['storage'])) {
            $props = $storageType['props'] ?? $this->props;
            $storage = new $storageType['storage']($props);
        }

        $uploadPath = $keyPath;

        $this->delete($uploadPath);

        $storage->saveFile($file, $uploadPath);

        return ['upload_path' => $uploadPath];
    }

    public function saveFileFromToken(string $token)
    {
        try {
            $decoded = $this->decodeToken($token);
        } catch (\Firebase\JWT\ExpiredException $e) {
            throw new BadRequestException('silahkan upload ulang file '.str_replace('-', ' ', $e->getPayload()->type).' anda, gagal upload karena file expired');
        } catch (Throwable $e) {
            throw new BadRequestException('token tidak valid: '.$e->getMessage());
        }

        $storage = $this->storage;

        if ($this->isDummy($decoded->type)) {
            return $decoded;
        }

        $storageType = $this->types[$decoded->type];

        if (!empty($storageType['storage'])) {
            $props = $storageType['props'] ?? $this->props;
            $storage = new $storageType['storage']($props);
        }

        $move = $storage->move($decoded->file_path, $decoded->target_path);

        if (!$move) {
            throw new FileManagerSaveFileFromTokenException($decoded);
        }

        return $decoded;
    }

    public function getUri($uri)
    {
        $storage = $this->storage;
        $parseUri = explode('/', $uri);

        if (count($parseUri) > 1) {
            $type = $parseUri[0];
            $storageType = $this->getStorageType($uri);

            if (!empty($storageType['storage'])) {
                $props = $storageType['props'] ?? $this->props;
                $storage = new $storageType['storage']($props);
            }

            if (!empty($storageType['path'])) {
                $parseUri[0] = $storageType['path'];
                $uri = implode('/', $parseUri);
            }
        }

        if (!empty($storageType['generator'])) {
            $generator = app($storageType['generator']);
            $generateBy = Auth::user() ?? null;
            $generator->generate($uri, $generateBy);
        }

        if ($this->isDummy($type)) {
            $uri = storage_path('app/dummy/dummy.pdf');
        } else {
            $uri = $storage->getUri($uri);
        }

        $fileName = basename($uri);
        $result = [
            'file_name' => $fileName,
            'uri' => $uri
        ];

        return $result;
    }

    public function getUriByToken(string $token)
    {
        try {
            $decoded = $this->decodeToken($token);
        } catch (\Firebase\JWT\ExpiredException $e) {
            throw new BadRequestException('silahkan upload ulang file '.str_replace('-', ' ', $e->getPayload()->type).' anda, gagal upload karena file expired');
        } catch (Throwable $e) {
            throw new BadRequestException('token tidak valid: '.$e->getMessage());
        }

        $storageType = $this->types[$decoded->type];

        if (!empty($storageType['storage'])) {
            $props = $storageType['props'] ?? $this->props;
            $storage = new $storageType['storage']($props);
        }

        $uri = $storage->getUri($decoded->file_path);
        $result = [
            'file_name' => $decoded->file_name,
            'uri' => $uri
        ];
        return $result;
    }

    protected function decodeToken($token)
    {
        $key = config('params.jwt.secret_key');
        $decoded = JWT::decode($token, new Key($key, 'HS256'));
        return $decoded;
    }

    protected function generateToken($type, $fileName, $filePath, $targetPath = null)
    {
        $key = config('params.jwt.secret_key');
        $now = date('Y-m-d H:i:s');
        $createdAt = strtotime($now);

        $sessExpiration = null;
        $admMasterRepository = app(\App\Repositories\Interfaces\AdmMasterRepositoryInterface::class);
        if ($admMasterRepository) {
            $sessExpiration = $admMasterRepository->findByKodeName(\App\Models\AdmMaster::TIPE_SESS_EXPIRATION);
        }
        $expiredTime = $sessExpiration ? $sessExpiration->display . ' seconds' : (config('params.jwt.expired_time') ?: '3600 seconds');
        $exp = strtotime($now . ' +' . $expiredTime);

        $payload = [
            'iss' => config('app.url'),
            'created_at' => $createdAt,
            'exp' => $exp,
            'type' => $type,
            'file_name' => $fileName,
            'file_path' => $filePath
        ];

        if ($targetPath) {
            $payload['target_path'] = $targetPath;
        }

        if (Auth::user()) {
            $payload['created_by'] = Auth::user()->id;
        }

        return JWT::encode($payload, $key, 'HS256');
    }

    public function rules($type = 'default')
    {
        return $this->types[$type]['rules'] ?? null;
    }

    public function validate(File $file, $type = 'default')
    {
        $rules = $this->rules($type);
        $errors = [];

        if (!empty($rules['mimes'])) {
            $mimes = explode(',', $rules['mimes']);

            if (!in_array($file->mimeType(), $mimes)) {
                $errors[] = 'File mime not allowed.';
            }
        }

        if (!empty($rules['extensions'])) {
            $extensions = explode(',', $rules['extensions']);

            if (!in_array($file->extension(), $extensions)) {
                $errors[] = 'File extension not allowed.';
            }
        }

        if (!empty($rules['size'])) {
            if (is_array($rules['size'])) {
                $min = $rules['size'][0] * 1024;
                if ($file->size() < $min) {
                    $errors[] = 'File size should be greater than equal '.$rules['size'][0].'.';
                }

                $max = $rules['size'][1] * 1024;
                if ($file->size() > $max) {
                    $errors[] = 'File size should be less than equal '.$rules['size'][1].'.';
                }
            } else {
                $size = $rules['size'] * 1024;
                if ($file->size() > $size) {
                    $errors[] = 'File size should be less than equal '.$rules['size'].'.';
                }
            }
        }

        if ($file->imagesize()) {
            if (!empty($rules['width'])) {
                if (is_array($rules['width'])) {
                    if ($file->width() < $rules['width'][0]) {
                        $errors[] = 'File width should be greater than equal '.$rules['width'][0].'.';
                    }

                    if ($file->width() > $rules['width'][1]) {
                        $errors[] = 'File width should be less than equal '.$rules['width'][1].'.';
                    }
                } else {
                    if ($file->width() > $rules['width']) {
                        $errors[] = 'File width should be less than equal '.$rules['width'].'.';
                    }
                }
            }

            if (!empty($rules['height'])) {
                if (is_array($rules['height'])) {
                    if ($file->height() < $rules['height'][0]) {
                        $errors[] = 'File height should be greater than equal '.$rules['height'][0].'.';
                    }

                    if ($file->height() > $rules['height'][1]) {
                        $errors[] = 'File height should be less than equal '.$rules['height'][1].'.';
                    }
                } else {
                    if ($file->height() > $rules['height']) {
                        $errors[] = 'File height should be less than equal '.$rules['height'].'.';
                    }
                }
            }
        }

        if ($errors) {
            $this->errors = $errors;
            return false;
        }

        return true;
    }

    public function errors()
    {
        return $this->errors;
    }

    public function error()
    {
        return $this->errors[0] ?? null;
    }

    protected function isDummy($type)
    {
        return $type == 'dummy' && in_array(env('APP_ENV'), ['local', 'dev']);
    }

    public function getAllFiles(?string $prefix = null): array
    {
        return $this->storage->getAllFiles($prefix);
    }

    public function getContent(string $file) {
        return $this->storage->getContent($file);
    }

    public function fileExists(string $file) {
        return $this->storage->fileExists($file);
    }

    public function saveToLocal(string $key, string $localPath): void
    {
        $this->storage->saveToLocal($key, $localPath);
    }
}
