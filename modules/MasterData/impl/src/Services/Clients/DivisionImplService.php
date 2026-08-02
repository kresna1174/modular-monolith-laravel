<?php

namespace Modules\MasterData\Impl\Services\Clients;

use Modules\MasterData\Client\DivisionClientInterface;
use Modules\MasterData\Impl\Repositories\Interfaces\DivisionRepositoryInterface;

class DivisionImplService implements DivisionClientInterface
{
    protected DivisionRepositoryInterface $repository;

    public function __construct(DivisionRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Check if a division exists by its ID.
     */
    public function exists(int $id): bool
    {
        return $this->repository->model()->where('id', $id)->exists();
    }
}

?>
