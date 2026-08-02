<?php

namespace Modules\MasterData\Impl\Controllers;

use Core\Auth;
use Core\Controllers\ApiController;
use Core\Controllers\Traits\ApiResourceManagerControllerTrait;
use Modules\MasterData\Impl\Services\Interfaces\CountryServiceInterface;

class CountryController extends ApiController
{
    use ApiResourceManagerControllerTrait;

    public function __construct(CountryServiceInterface $service)
    {
        $this->service = $service;
        $this->service->setUser(Auth::user());
    }
}

?>
