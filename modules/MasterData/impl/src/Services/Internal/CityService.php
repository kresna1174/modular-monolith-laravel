<?php

namespace Modules\MasterData\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\MasterData\Impl\Repositories\CityRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\CityRepositoryInterface;
use Modules\MasterData\Impl\Services\Interfaces\CityServiceInterface;
use Modules\MasterData\Impl\Validations\CityValidation;

class CityService extends ResourceManagerService implements ResourceManagerServiceInterface, CityServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function __construct(CityRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function validator($params = [])
    {
        return new CityValidation($params);
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => CityRepository::SORT_ASC]
        ])->get($limit);
    }

    public function getByCountryAndProvinceUuid(string $countryUuid, string $provinceUuid)
    {
        return $this->repository->findByCountryAndProvinceUuid($countryUuid, $provinceUuid);
    }
}

?>
