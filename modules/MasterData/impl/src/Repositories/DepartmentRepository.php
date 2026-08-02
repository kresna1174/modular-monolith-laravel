<?php

namespace Modules\MasterData\Impl\Repositories;

use Core\Repositories\Interfaces\DataProviderRepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\Interfaces\WithUserObjectRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Core\Repositories\Traits\DataProviderRepositoryTrait;
use Core\Repositories\Traits\UserObjectRepositoryTrait;
use Modules\MasterData\Impl\Models\Department;
use Modules\MasterData\Impl\Repositories\Interfaces\DepartmentRepositoryInterface;

class DepartmentRepository extends ResourceManagerRepository implements ResourceManagerRepositoryInterface, DataProviderRepositoryInterface, DepartmentRepositoryInterface, WithUserObjectRepositoryInterface
{
    use DataProviderRepositoryTrait;
    use UserObjectRepositoryTrait;

    public function model()
    {
        return new Department();
    }

    protected function querySet()
    {
        return $this->model()->query();
    }

    protected function columns() {
        return [
            'id', 'uuid', 'name', 'code', 'is_active', 'created_at', 'updated_at',
        ];
    }

    public function userQuerySet($builder, $user)
    {

    }
}

?>
