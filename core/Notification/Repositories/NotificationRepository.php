<?php

namespace Core\Notification\Repositories;

use App\Models\VndUser;
use Core\Notification\Models\Notification;
use Core\Repositories\Interfaces\DataProviderRepositoryInterface;
use Core\Repositories\Interfaces\RepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Core\Repositories\Traits\DataProviderRepositoryTrait;

class NotificationRepository extends ResourceManagerRepository implements RepositoryInterface, ResourceManagerRepositoryInterface, DataProviderRepositoryInterface
{
    use DataProviderRepositoryTrait;

    protected $notificationToRepository;

    public function __construct(NotificationToRepository $notificationToRepository)
    {
        $this->notificationToRepository = $notificationToRepository;    
    }

    public function model() {
        return new Notification();
    }

    protected function columns()
    {
        return [
            'id', 'uuid', 'title', 'message', 'activity', 'data', 'url', 'to', 'is_close', 'created_at', 'updated_at', 'created_by', 'updated_by',
            ['notification_to', ['is_open', 'is_read', 'is_close']]
        ];
    }

    protected function searchRule() {
        return [
            'except' => ['*uuid', '*id', 'url', 'data', 'created_at', 'updated_at']
        ];
    }

    protected function filterRule()
    {
        return [
            'activity' => 'in',
            'created_at' => 'between',
            'updated_at' => 'between',
        ];
    }

    protected function querySet()
    {
        return $this->model()->join('notification_to', 'notification_to.notification_id', '=', 'notification.id');
    }

    public function userQuerySet($user)
    {
        $querySet = $this->querySet();
        $querySet->where(function($builder) use ($user) {
            $builder->where('notification_to.user_id', $user->id)
            ->when(!$user instanceof VndUser, function ($query) use ($user) {
                $query->orWhereIn('notification_to.user_id', $user->employee->userDelegatedToMe())
                    ->where('notification_to.user_type', 'USER');
            })
            ->when($user instanceof VndUser, function ($query) {
                $query->orWhere('notification_to.user_type', 'VENDOR');
            });
        });

        return $querySet;
    }

    public function findOpenNotificationByRef($ref, $refId) {
        return $this->model()->where('is_close', false)
            ->where('ref', $ref)
            ->where('ref_id', $refId)
            ->first();
    }

    public function store(array $params = []) {
        $result = $this->model()->create($this->setStoreData($params));        
        $params['user_id'] = !is_array($params['user_id']) ? [$params['user_id']] : $params['user_id'];        
        
        foreach ($params['user_id'] as $userId) {
            $this->notificationToRepository->store([
                'notification_id' => $result->id,
                'user_id' => $userId,
                'user_type' => $params['user_type'] ?? 'USER',
            ]);
        }        
    }

    public function open($userId, string $uuid = null)
    {
        if ($uuid) {
            $notification = $this->find($uuid);
            $to = $notification->to()->where('user_id', $userId)->first();
            $to->is_open = true;
            $to->save();
        } else {
            $this->notificationToRepository->open($userId);
        }
    }

    public function read($userId, string $uuid = null)
    {
        if ($uuid) {
            $notification = $this->find($uuid);
            $to = $notification->to()->where('user_id', $userId)->first();
            $to->is_read = true;
            $to->save();
        } else {
            $this->notificationToRepository->read($userId);
        }
    }

    public function close(string $uuid, $userId = null)
    {
        $result = false;
        $notification = $this->findOrFail($uuid);
        if ($userId) {
            $to = $notification->to()->where('user_id', $userId)->first();
            $to->is_close = true;
            $result = $to->save();

            if ($notification->to()->where('is_close', false)->count() == 0) {
                $notification->is_close = true;
                $result = $notification->save();
            }
            
        } else {
            $notification->is_close = true;            
            $notification->to()->update(['is_close' => true]);
            $result = $notification->save();
        }

        return $result;
    }

    protected function setStoreData(array $data) {
        $data = parent::setStoreData($data);      
        if (!empty($data['title']))  {
            $data['title'] = substr($data['title'],0, 255);
        }
        return $data;
    }
}