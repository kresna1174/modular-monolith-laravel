<?php

namespace Modules\Rbac\Impl\Controllers;

use Core\Auth;
use Core\Controllers\ApiController;
use Core\Controllers\Traits\ApiResourceManagerControllerTrait;
use Modules\Rbac\Impl\Services\Interfaces\MenuServiceInterface;

class MenuController extends ApiController
{
    use ApiResourceManagerControllerTrait;

    public function __construct(MenuServiceInterface $service)
    {
        $this->service = $service;
        $this->service->setUser(Auth::user());
    }
}

?>
