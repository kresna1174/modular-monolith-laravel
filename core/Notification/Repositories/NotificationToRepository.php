<?php

namespace Core\Notification\Repositories;

use Core\Auth;
use Core\Notification\Models\NotificationTo;
use Core\Repositories\Interfaces\RepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Illuminate\Support\Str;

class NotificationToRepository extends ResourceManagerRepository implements RepositoryInterface, ResourceManagerRepositoryInterface
{    

    public function model() {
        return new NotificationTo();
    }

    public function open($userId)
    {
        return $this->model()->where('user_id', $userId)
            ->where('is_open', false)
            ->update(['is_open' => true]);
    }

    public function read($userId)
    {
        return $this->model()->where('user_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}