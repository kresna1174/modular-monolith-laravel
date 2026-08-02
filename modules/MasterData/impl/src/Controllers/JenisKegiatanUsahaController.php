<?php

namespace Modules\MasterData\Impl\Controllers;

use Core\Auth;
use Core\Controllers\ApiController;
use Core\Controllers\Traits\ApiResourceManagerControllerTrait;
use Modules\MasterData\Impl\Services\Interfaces\JenisKegiatanUsahaServiceInterface;

class JenisKegiatanUsahaController extends ApiController
{
    use ApiResourceManagerControllerTrait;

    public function __construct(JenisKegiatanUsahaServiceInterface $service)
    {
        $this->service = $service;
        $this->service->setUser(Auth::user());
    }
}

?>
