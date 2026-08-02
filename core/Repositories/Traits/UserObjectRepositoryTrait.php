<?php

namespace Core\Repositories\Traits;

trait UserObjectRepositoryTrait {
    
    protected $user;

    public function setUser($user)
    {
        $this->user = $user;
        return $this;
    }
}