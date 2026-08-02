<?php

namespace Modules\MasterData\Impl\Services\Clients;

use Modules\MasterData\Client\RoleClientInterface;
use Modules\MasterData\Impl\Repositories\Interfaces\RoleRepositoryInterface;

class RoleImplService implements RoleClientInterface
{
    protected RoleRepositoryInterface $repository;

    public function __construct(RoleRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Check if a role exists by its ID.
     */
    public function exists(int $id): bool
    {
        return $this->repository->model()->where('id', $id)->exists();
    }
}

?>
