<?php

namespace Modules\MasterData\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\MasterData\Impl\Repositories\RoleRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\RoleRepositoryInterface;
use Modules\MasterData\Impl\Services\Interfaces\RoleServiceInterface;
use Modules\MasterData\Impl\Validations\RoleValidation;

class RoleService extends ResourceManagerService implements ResourceManagerServiceInterface, RoleServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function validator($params = [])
    {
        return new RoleValidation($params);
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => RoleRepository::SORT_ASC]
        ])->get($limit);
    }
}

?>
