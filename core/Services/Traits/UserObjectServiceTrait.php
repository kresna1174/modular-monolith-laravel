<?php

namespace Core\Services\Traits;

use Core\Repositories\Interfaces\WithUserObjectRepositoryInterface;

trait UserObjectServiceTrait {
    
    protected $user;

    public function setUser($user)
    {
        $this->user = $user;
        if (!empty($this->repository) && $this->repository instanceof WithUserObjectRepositoryInterface) {
            $this->repository->setUser($user);
        }
        return $this;
    }
}