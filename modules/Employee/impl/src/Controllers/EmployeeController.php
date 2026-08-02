<?php

namespace Modules\Employee\Impl\Controllers;

use Core\Auth;
use Core\Controllers\ApiController;
use Core\Controllers\Traits\ApiResourceManagerControllerTrait;
use Modules\Employee\Impl\Services\Interfaces\EmployeeServiceInterface;

class EmployeeController extends ApiController
{
    use ApiResourceManagerControllerTrait;

    public function __construct(EmployeeServiceInterface $service)
    {
        $this->service = $service;
        $this->service->setUser(Auth::user());
    }
}

?>
