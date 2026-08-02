<?php

namespace Modules\Employee\Impl\Repositories;

use Core\Repositories\Interfaces\DataProviderRepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\Interfaces\WithUserObjectRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Core\Repositories\Traits\DataProviderRepositoryTrait;
use Core\Repositories\Traits\UserObjectRepositoryTrait;
use Modules\Employee\Impl\Models\Employee;
use Modules\Employee\Impl\Repositories\Interfaces\EmployeeRepositoryInterface;

class EmployeeRepository extends ResourceManagerRepository implements ResourceManagerRepositoryInterface, DataProviderRepositoryInterface, EmployeeRepositoryInterface, WithUserObjectRepositoryInterface
{
    use DataProviderRepositoryTrait;
    use UserObjectRepositoryTrait;

    public function model()
    {
        return new Employee();
    }

    protected function querySet()
    {
        return $this->model()->query();
    }

    protected function columns() {
        return [
            'id', 'uuid', 'name', 'code', 'email', 'department_id', 'position_id', 'division_id', 'is_active', 'created_at', 'updated_at',
        ];
    }

    public function userQuerySet($builder, $user)
    {

    }
}

?>
