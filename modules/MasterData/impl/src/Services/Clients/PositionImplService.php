<?php

namespace Modules\MasterData\Impl\Services\Clients;

use Modules\MasterData\Client\PositionClientInterface;
use Modules\MasterData\Impl\Repositories\Interfaces\PositionRepositoryInterface;

class PositionImplService implements PositionClientInterface
{
    protected PositionRepositoryInterface $repository;

    public function __construct(PositionRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Check if a position exists by its ID.
     */
    public function exists(int $id): bool
    {
        return $this->repository->model()->where('id', $id)->exists();
    }
}

?>
