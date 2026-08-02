<?php

namespace Modules\MasterData\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\MasterData\Impl\Repositories\CountryRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\CountryRepositoryInterface;
use Modules\MasterData\Impl\Services\Interfaces\CountryServiceInterface;
use Modules\MasterData\Impl\Validations\CountryValidation;

class CountryService extends ResourceManagerService implements ResourceManagerServiceInterface, CountryServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function __construct(CountryRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function validator($params = [])
    {
        return new CountryValidation($params);
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => CountryRepository::SORT_ASC]
        ])->get($limit);
    }
}

?>
