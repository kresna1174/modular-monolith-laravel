<?php

namespace Modules\MasterData\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\MasterData\Impl\Repositories\ProvinceRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\ProvinceRepositoryInterface;
use Modules\MasterData\Impl\Services\Interfaces\ProvinceServiceInterface;
use Modules\MasterData\Impl\Validations\ProvinceValidation;

class ProvinceService extends ResourceManagerService implements ResourceManagerServiceInterface, ProvinceServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function __construct(ProvinceRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function validator($params = [])
    {
        return new ProvinceValidation($params);
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => ProvinceRepository::SORT_ASC]
        ])->get($limit);
    }

    public function getByCountryUuid(string $countryUuid)
    {
        return $this->repository->findByCountryUuid($countryUuid);
    }
}

?>
