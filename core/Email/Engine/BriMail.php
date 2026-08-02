<?php

namespace Core\Email\Engine;

use App\Services\Interfaces\FileManagerServiceInterface;
use Core\Email\Engine\Interfaces\EmailEngineInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Throwable;

class BriMail implements EmailEngineInterface {

    protected $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }    

    public function send($to, $subject, $bodyContent, $attachment = null)
    {                
        try {
            $params = [
                'produk' => $this->config['produk'],
                'emailTo' => $to['to'],
                'subjek' => $subject,
                'pesan' => $bodyContent,
                'sendTime' => date('Y-m-d H:i:s')
            ];

            if (!empty($to['cc'])) {
                $params['emailCc'] = $to['cc'];
            } else {
                $params['emailCc'] = $this->config['default_cc'];
            }

            if ($attachment) {
                $sftpConfig = [
                    'driver' => 'sftp',
                    'host' => $this->config['attachment_host'],
                    'port' => (int) $this->config['attachment_port'],
                    'username' => $this->config['attachment_username'],
                    'password' => $this->config['attachment_password'],                    
                    'root' => $this->config['attachment_root'],
                    'debug' => $this->config['attachment_debug'],
                    'attachment_path' => $this->config['attachment_path'],
                    'timeout' => 30,
                ];                                

                $fileManager = app()->make(FileManagerServiceInterface::class);
                $attachmentFile = $fileManager->getUri($attachment);

                $sftpDisk = Storage::build($sftpConfig);                                    
                $uploaded = $sftpDisk->put(basename($attachmentFile['file_name']), file_get_contents($attachmentFile['uri']));                

                if (!$uploaded) {
                    throw new BadRequestException('SFTP Error: failed upload attachment to sftp server');
                }

                $params['attachment'] = $sftpConfig['attachment_path'].basename($attachmentFile['file_name']);                
            }

            $response = Http::withBasicAuth($this->config['username'], $this->config['password'])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'appname' => config('app.name')
                ])
                ->withOptions(config('params.emailManager.verify_ssl'))
                ->post($this->config['url'], $params);

                if ($response->successful()) {
                    $result = [
                        'status' => $response->status(),
                        'response' => $response->body()
                    ];
                    return $result;
                } else {
                    $result = [
                        'status' => $response->status(),
                        'response' => $response->body()
                    ];
                    throw new BadRequestException(json_encode($result));
                }
        } catch (Throwable $e) {                         
            throw new BadRequestException($e->getMessage());
        }        
    }
}