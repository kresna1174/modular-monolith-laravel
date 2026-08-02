<?php

namespace Core\Notification;

use App\Models\VndUser;
use Core\Auth;
use Core\Notification\Repositories\NotificationRepository;
use Core\UserGroup;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class NotificationManager {

    const PATTERN = '/\$\{([^}]+)\}/';
    const ACTION_READ = 'read';
    const ACTION_OPEN = 'open';
    const ACTION_CLOSE = 'close';

    protected $config;
    protected $defaultChannel;
    protected $repository;
    protected $template;

    public function __construct($config = null)
    {
        $this->config = $config;
        $this->defaultChannel = $config['channel'];
        $this->repository = app()->make($config['repository']);
        $this->template = $config['template'] ?? [];
    }

    public function get($user = null)
    {        
        $user ??= Auth::user();
        return $this->repository->dataProvider([
            'querySet' => $this->repository->userQuerySet($user),
            'pagination' => ['pageSize' => 10],
            'sort' => ['created_at' => NotificationRepository::SORT_DESC]
        ])->get();
    }

    public function push($to, array $params)
    {
        $notification  = [
            'title' => '',
            'message' => '',
            'url' => ''
        ];

        $channel = $params['channel'] ?? $this->defaultChannel;
        $template = $params['template'] ?? null;      
        $sendDelegated = $params['sendDelegated'] ?? false;
        
        if ($template && !empty($this->config['template'][$template])) {            
            $notification = $this->config['template'][$template];
        }

        $notification['channel'] = $channel;

        if (!empty($params['activity'])) {
            $notification['activity'] = $params['activity'];
        }

        if (!empty($params['title'])) {
            $notification['title'] = $params['title'];
        }

        if (!empty($params['message'])) {
            $notification['message'] = $params['message'];
        }

        if (!empty($params['url'])) {
            $notification['url'] = $params['url'];
        }        
        
        if (!empty($params['data'])) {
            $notification['title'] = $this->render($notification['title'], $params['data']);
            $notification['message'] = $this->render($notification['message'], $params['data']);
            $notification['url'] = $this->render($notification['url'], $params['data']);
            $notification['data'] = json_encode($params['data']);
        }        

        if (!empty($params['ref'])) {
            if (is_array($params['ref'])) {
                $ref = $params['ref']['ref'];
                $refId = $params['ref']['ref_id'];
            } else {
                $ref = get_class($params['ref']);
                $refId = $params['ref']->getKey(); 
            }

            $notification['ref'] = $ref;
            $notification['ref_id'] = $refId;
        }
        
        if ($to instanceof UserGroup) {  
            $to->setReadDelegation($sendDelegated);          
            $notification['to'] = json_encode($to->criteria());
            $notification['user_id'] = $to->getUserId();
        } elseif ($to instanceof VndUser) {
            $notification['to'] = json_encode(['vendor' => $to->id]);
            $notification['user_id'] = $to->id;
            $notification['user_type'] = 'VENDOR';
        } else {    
            $notification['to'] = json_encode(['user' => $to]);
            $notification['user_id'] = $to;
        }
        
        return $this->repository->store($notification);        
    }        

    public function close($transaction, $user = null)
    {
        if (is_array($transaction)) {
            $ref = $transaction['ref'];
            $refId = $transaction['ref_id'];
        } else {
            $ref = get_class($transaction);
            $refId = $transaction->getKey();
        }
        $notification = $this->repository->findOpenNotificationByRef($ref, $refId);

        if ($notification) {
            $userId = !empty($user) ? $user->id : null;
            $notification->close($userId);
        }
    }

    public function action(string $action, string $uuid = null, $user = null)
    {
        $user ??= Auth::user();

        if (!in_array($action, [self::ACTION_OPEN, self::ACTION_READ])) {
            throw new BadRequestException(__('Invalid action'));
        }
        
        if ($action == self::ACTION_OPEN) {            
            $this->repository->open($user->id, $uuid);
        }

        if ($action == self::ACTION_READ) {
            $this->repository->read($user->id, $uuid);
        }
    }

    public static function render($content, array $params)
    {
        preg_match_all(self::PATTERN, $content, $matches);
        
        $keys = $matches[1];

        foreach ($keys as $key) {
            $value = !empty($params[$key]) ? $params[$key] : '';
            $content = str_replace('${'.$key.'}', $value, $content);
        }

        return $content;
    }
}