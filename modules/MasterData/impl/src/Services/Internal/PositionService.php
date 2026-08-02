<?php

namespace Modules\MasterData\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\MasterData\Impl\Repositories\PositionRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\PositionRepositoryInterface;
use Modules\MasterData\Impl\Services\Interfaces\PositionServiceInterface;
use Modules\MasterData\Impl\Validations\PositionValidation;

class PositionService extends ResourceManagerService implements ResourceManagerServiceInterface, PositionServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function validator($params = [])
    {
        return new PositionValidation($params);
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => PositionRepository::SORT_ASC]
        ])->get($limit);
    }
}

?>
