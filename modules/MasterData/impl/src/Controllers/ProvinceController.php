<?php

namespace Modules\MasterData\Impl\Controllers;

use Core\Auth;
use Core\Controllers\ApiController;
use Core\Controllers\Traits\ApiResourceManagerControllerTrait;
use Modules\MasterData\Impl\Services\Interfaces\ProvinceServiceInterface;
use Throwable;

class ProvinceController extends ApiController
{
    use ApiResourceManagerControllerTrait;

    public function __construct(ProvinceServiceInterface $service)
    {
        $this->service = $service;
        $this->service->setUser(Auth::user());
    }

    /**
     * Get provinces belonging to a specific country UUID.
     */
    public function getByCountryUuid($uuid_country)
    {
        try {
            $result = $this->service->getByCountryUuid($uuid_country);
            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }
}

?>
