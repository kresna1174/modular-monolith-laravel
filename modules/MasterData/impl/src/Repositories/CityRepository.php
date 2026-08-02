<?php

namespace Modules\MasterData\Impl\Repositories;

use Core\Repositories\Interfaces\DataProviderRepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\Interfaces\WithUserObjectRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Core\Repositories\Traits\DataProviderRepositoryTrait;
use Core\Repositories\Traits\UserObjectRepositoryTrait;
use Modules\MasterData\Impl\Models\City;
use Modules\MasterData\Impl\Models\Country;
use Modules\MasterData\Impl\Models\Province;
use Modules\MasterData\Impl\Repositories\Interfaces\CityRepositoryInterface;

class CityRepository extends ResourceManagerRepository implements ResourceManagerRepositoryInterface, DataProviderRepositoryInterface, CityRepositoryInterface, WithUserObjectRepositoryInterface
{
    use DataProviderRepositoryTrait;
    use UserObjectRepositoryTrait;

    public function model()
    {
        return new City();
    }

    protected function querySet()
    {
        return $this->model()->query();
    }

    protected function columns()
    {
        return ['id', 'uuid', 'name', 'province_id', 'created_by', 'updated_by', 'created_at', 'updated_at'];
    }

    public function findByCountryAndProvinceUuid(string $countryUuid, string $provinceUuid)
    {
        // 1. Find Country by UUID
        $country = Country::where('uuid', $countryUuid)->first();
        if (!$country) {
            return collect();
        }

        // 2. Find Province by UUID and ensure it belongs to that Country
        $province = Province::where('uuid', $provinceUuid)
            ->where('country_id', $country->id)
            ->first();

        if (!$province) {
            return collect();
        }

        // 3. Get Cities belonging to the verified Province
        return $this->model()->where('province_id', $province->id)->get();
    }
}

?>
