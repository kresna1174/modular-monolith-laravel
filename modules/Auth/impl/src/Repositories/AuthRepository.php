<?php

namespace Modules\Auth\Impl\Repositories;

use Modules\Auth\Impl\Models\Users;
use Modules\Auth\Impl\Repositories\Interfaces\AuthRepositoryInterface;
use Modules\Auth\Impl\Services\Interfaces\AuthServiceInterface;

class AuthRepository implements AuthRepositoryInterface
{
    public function model()
    {
        return new Users();
    }
}

?>
