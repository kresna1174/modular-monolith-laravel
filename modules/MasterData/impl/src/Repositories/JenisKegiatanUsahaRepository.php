<?php

namespace Modules\MasterData\Impl\Repositories;

use Core\Repositories\Interfaces\DataProviderRepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\Interfaces\WithUserObjectRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Core\Repositories\Traits\DataProviderRepositoryTrait;
use Core\Repositories\Traits\UserObjectRepositoryTrait;
use Modules\MasterData\Impl\Models\JenisKegiatanUsaha;
use Modules\MasterData\Impl\Repositories\Interfaces\JenisKegiatanUsahaRepositoryInterface;

class JenisKegiatanUsahaRepository extends ResourceManagerRepository implements ResourceManagerRepositoryInterface, DataProviderRepositoryInterface, JenisKegiatanUsahaRepositoryInterface, WithUserObjectRepositoryInterface
{
    use DataProviderRepositoryTrait;
    use UserObjectRepositoryTrait;

    public function model()
    {
        return new JenisKegiatanUsaha();
    }

    protected function querySet()
    {
        return $this->model()->query();
    }

    protected function columns()
    {
        return ['id', 'uuid', 'name', 'created_by', 'updated_by', 'created_at', 'updated_at'];
    }

    public function userQuerySet($builder, $user)
    {
    }
}

?>
