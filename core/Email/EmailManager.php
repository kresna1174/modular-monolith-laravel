<?php

namespace Core\Email;

use App\Jobs\SendEmailJob;
use Core\Email\Models\LogEmail;
use Core\UserGroup;
use Exception;
use Illuminate\Database\Eloquent\Model;

class EmailManager {

    protected $config;
    protected $engine;
    protected $repository;
    protected $transaction;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->engine = new $this->config['engine']($this->config['props'] ?? null);
        $this->repository = new $this->config['logRepository'];
    }

    public function send($to, ?string $subject = '', ?string $bodyContent = '', $attachment = null, string $type = null, $ref = null, $useQueue = null)
    {
        $to = $this->buildTo($to);
        $batchNumber = $this->repository->batchNumber();

        foreach ($to as $key => $_to) {

            try {
                $logTo = $_to['to'];
                if (empty($logTo)) {
                    continue;
                }
                if (!empty($this->config['email_debug'])) {
                    $logTo .=' => '.$this->config['email_debug'];
                    $_to['to'] = $this->config['email_debug'];
                }

                $sourceRef = $ref[$key] ?? $ref;

                if ($sourceRef instanceof Model) {
                    $sourceRef['ref'] = get_class($sourceRef);
                    $sourceRef['ref_id'] = $sourceRef->getKey();
                }

                $log = $this->repository->store([
                    'to' => $logTo,
                    'title' => $subject,
                    'message' => $bodyContent,
                    'type' => $type,
                    'batch_number' => $batchNumber,
                    'ref' => $sourceRef['ref'] ?? null,
                    'ref_id' => $sourceRef['ref_id'] ?? null,
                    'attachment' => $attachment,
                ]);

                if (!empty($this->config['email_debug'])) {
                    $to = $this->config['email_debug'];
                }

                $isQueueUsed = $useQueue?? config('params.emailManager.email_queue');

                if($isQueueUsed){
                    SendEmailJob::dispatch($log->id);
                    $log->status_kirim = LogEmail::STATUS_NOT_SEND;
                }else{
                    $result = $this->engine->send($_to, $subject, $bodyContent, $attachment);
                    if (!empty($result['response'])) {
                        $log->log = $result['response'];
                    }
                    $log->time_send = date('Y-m-d H:i:s');
                    $log->status_kirim = LogEmail::STATUS_SUCCESS;
                }
                $log->save();

            } catch (Exception $e) {
                $log->status_kirim = LogEmail::STATUS_FAILED;
                $log->log = $e->getMessage();
                $log->save();
            }
        }
    }

    public function sendEmailQueue($logEmailId)
    {
        try {
            $log = $this->repository->findById($logEmailId);
            $to = $this->buildTo($log->to);
            $result = $this->engine->send($to[0], $log->title, $log->message, $log->attachment);

            if (!empty($result['response'])) {
                $log->log = $result['response'];
            }

            $log->time_send = date('Y-m-d H:i:s');
            $log->status_kirim = LogEmail::STATUS_SUCCESS;

            $log->save();

        } catch (Exception $e) {
            $log->status_kirim = LogEmail::STATUS_FAILED;
            $log->log = $e->getMessage();
            $log->save();
        }
    }

    public function buildTo($to)
    {
        if ($to instanceof UserGroup) {
            $to = $to->getUserEmail();
        }

        $result = [];
        if ((is_array($to) && empty($to['to'])) || !is_array($to)) {
            $result = is_array($to) ? $to : [$to];
        } elseif (is_array($to) && !empty($to['to'])) {
            $result = is_array($to['to']) ? $to['to'] : [$to['to']];
        }


        foreach ($result as $key => $_to) {
            $result[$key] = ['to' => $_to];

            if (!empty($to['cc'])) {
                $result[$key]['cc'] = $to['cc'];
            }

            if (!empty($to['bcc'])) {
                $result[$key]['bcc'] = $to['bcc'];
            }
        }

        return $result;
    }
}
