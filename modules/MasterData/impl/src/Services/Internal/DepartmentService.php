<?php

namespace Modules\MasterData\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\MasterData\Impl\Repositories\DepartmentRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\DepartmentRepositoryInterface;
use Modules\MasterData\Impl\Services\Interfaces\DepartmentServiceInterface;
use Modules\MasterData\Impl\Validations\DepartmentValidation;

class DepartmentService extends ResourceManagerService implements ResourceManagerServiceInterface, DepartmentServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function validator($params = [])
    {
        return new DepartmentValidation($params);
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => DepartmentRepository::SORT_ASC]
        ])->get($limit);
    }
}

?>
