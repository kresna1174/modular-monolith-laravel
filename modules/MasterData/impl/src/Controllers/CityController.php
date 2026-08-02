<?php

namespace Modules\MasterData\Impl\Controllers;

use Core\Auth;
use Core\Controllers\ApiController;
use Core\Controllers\Traits\ApiResourceManagerControllerTrait;
use Modules\MasterData\Impl\Services\Interfaces\CityServiceInterface;
use Throwable;

class CityController extends ApiController
{
    use ApiResourceManagerControllerTrait;

    public function __construct(CityServiceInterface $service)
    {
        $this->service = $service;
        $this->service->setUser(Auth::user());
    }

    /**
     * Get cities belonging to a specific province UUID and country UUID.
     */
    public function getByProvinceUuid($uuid_country, $uuid_province)
    {
        try {
            $result = $this->service->getByCountryAndProvinceUuid($uuid_country, $uuid_province);
            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }
}

?>
