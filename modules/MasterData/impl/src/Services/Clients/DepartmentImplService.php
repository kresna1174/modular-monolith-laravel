<?php

namespace Modules\MasterData\Impl\Services\Clients;

use Modules\MasterData\Client\DepartmentClientInterface;
use Modules\MasterData\Impl\Repositories\Interfaces\DepartmentRepositoryInterface;

class DepartmentImplService implements DepartmentClientInterface
{
    protected DepartmentRepositoryInterface $repository;

    public function __construct(DepartmentRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Check if a department exists by its ID.
     */
    public function exists(int $id): bool
    {
        return $this->repository->model()->where('id', $id)->exists();
    }
}

?>
