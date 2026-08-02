<?php

namespace Modules\Rbac\Impl\Repositories;

use Core\Repositories\Interfaces\DataProviderRepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\Interfaces\WithUserObjectRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Core\Repositories\Traits\DataProviderRepositoryTrait;
use Core\Repositories\Traits\UserObjectRepositoryTrait;
use Modules\Rbac\Impl\Models\Menu;
use Modules\Rbac\Impl\Repositories\Interfaces\MenuRepositoryInterface;

class MenuRepository extends ResourceManagerRepository implements ResourceManagerRepositoryInterface, DataProviderRepositoryInterface, MenuRepositoryInterface, WithUserObjectRepositoryInterface
{
    use DataProviderRepositoryTrait;
    use UserObjectRepositoryTrait;

    public function model()
    {
        return new Menu();
    }

    protected function querySet()
    {
        return $this->model()->query()->with(['permission']);
    }

    protected function columns()
    {
        return [
            'id', 'name', 'route', 'icon', 'parent_id', 'permission_id', 'order', 'created_at', 'updated_at',
        ];
    }

    public function userQuerySet($builder, $user)
    {

    }
}

?>
