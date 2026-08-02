<?php

namespace Modules\MasterData\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\MasterData\Impl\Repositories\DivisionRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\DivisionRepositoryInterface;
use Modules\MasterData\Impl\Services\Interfaces\DivisionServiceInterface;
use Modules\MasterData\Impl\Validations\DivisionValidation;

class DivisionService extends ResourceManagerService implements ResourceManagerServiceInterface, DivisionServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function validator($params = [])
    {
        return new DivisionValidation($params);
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => DivisionRepository::SORT_ASC]
        ])->get($limit);
    }
}

?>
