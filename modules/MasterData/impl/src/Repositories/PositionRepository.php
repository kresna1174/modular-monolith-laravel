<?php

namespace Modules\MasterData\Impl\Repositories;

use Core\Repositories\Interfaces\DataProviderRepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\Interfaces\WithUserObjectRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Core\Repositories\Traits\DataProviderRepositoryTrait;
use Core\Repositories\Traits\UserObjectRepositoryTrait;
use Modules\MasterData\Impl\Models\Position;
use Modules\MasterData\Impl\Repositories\Interfaces\PositionRepositoryInterface;

class PositionRepository extends ResourceManagerRepository implements ResourceManagerRepositoryInterface, DataProviderRepositoryInterface, PositionRepositoryInterface, WithUserObjectRepositoryInterface
{
    use DataProviderRepositoryTrait;
    use UserObjectRepositoryTrait;

    public function model()
    {
        return new Position();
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
