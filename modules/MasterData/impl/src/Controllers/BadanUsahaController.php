<?php

namespace Modules\MasterData\Impl\Controllers;

use Core\Auth;
use Core\Controllers\ApiController;
use Core\Controllers\Traits\ApiResourceManagerControllerTrait;
use Modules\MasterData\Impl\Services\Interfaces\BadanUsahaServiceInterface;

class BadanUsahaController extends ApiController
{
    use ApiResourceManagerControllerTrait;

    public function __construct(BadanUsahaServiceInterface $service)
    {
        $this->service = $service;
        $this->service->setUser(Auth::user());
    }
}

?>
