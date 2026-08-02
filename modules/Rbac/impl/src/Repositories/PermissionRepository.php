<?php

namespace Modules\Rbac\Impl\Repositories;

use Core\Repositories\Interfaces\DataProviderRepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\Interfaces\WithUserObjectRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Core\Repositories\Traits\DataProviderRepositoryTrait;
use Core\Repositories\Traits\UserObjectRepositoryTrait;
use Modules\Rbac\Impl\Models\Permission;
use Modules\Rbac\Impl\Repositories\Interfaces\PermissionRepositoryInterface;

class PermissionRepository extends ResourceManagerRepository implements ResourceManagerRepositoryInterface, DataProviderRepositoryInterface, PermissionRepositoryInterface, WithUserObjectRepositoryInterface
{
    use DataProviderRepositoryTrait;
    use UserObjectRepositoryTrait;

    public function model()
    {
        return new Permission();
    }

    protected function querySet()
    {
        return $this->model()->query();
    }

    protected function columns()
    {
        return [
            'id', 'name', 'description', 'created_at', 'updated_at',
        ];
    }

    public function userQuerySet($builder, $user)
    {

    }
}

?>
