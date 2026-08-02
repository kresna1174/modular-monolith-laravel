<?php

namespace Modules\MasterData\Impl\Repositories;

use Core\Repositories\Interfaces\DataProviderRepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\Interfaces\WithUserObjectRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Core\Repositories\Traits\DataProviderRepositoryTrait;
use Core\Repositories\Traits\UserObjectRepositoryTrait;
use Modules\MasterData\Impl\Models\Country;
use Modules\MasterData\Impl\Models\Province;
use Modules\MasterData\Impl\Repositories\Interfaces\ProvinceRepositoryInterface;

class ProvinceRepository extends ResourceManagerRepository implements ResourceManagerRepositoryInterface, DataProviderRepositoryInterface, ProvinceRepositoryInterface, WithUserObjectRepositoryInterface
{
    use DataProviderRepositoryTrait;
    use UserObjectRepositoryTrait;

    public function model()
    {
        return new Province();
    }

    protected function querySet()
    {
        return $this->model()->query();
    }

    protected function columns()
    {
        return ['id', 'uuid', 'name', 'country_id', 'created_by', 'updated_by', 'created_at', 'updated_at'];
    }

    public function findByCountryUuid(string $countryUuid)
    {
        $country = Country::where('uuid', $countryUuid)->first();
        if (!$country) {
            return collect();
        }
        return $this->model()->where('country_id', $country->id)->get();
    }

    public function userQuerySet($builder, $user)
    {
    }
}

?>
