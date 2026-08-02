<?php

namespace Modules\Rbac\Impl\Controllers;

use Core\Auth;
use Core\Controllers\ApiController;
use Core\Controllers\Traits\ApiResourceManagerControllerTrait;
use Modules\Rbac\Impl\Services\Interfaces\PermissionServiceInterface;

class PermissionController extends ApiController
{
    use ApiResourceManagerControllerTrait;

    public function __construct(PermissionServiceInterface $service)
    {
        $this->service = $service;
        $this->service->setUser(Auth::user());
    }
}

?>
