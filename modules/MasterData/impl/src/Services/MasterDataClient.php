<?php

namespace Modules\MasterData\Impl\Services;

use Modules\MasterData\Client\MasterDataClientInterface;
use Modules\MasterData\Impl\Services\Interfaces\DepartmentServiceInterface;

class MasterDataClient implements MasterDataClientInterface
{
    protected DepartmentServiceInterface $departmentService;

    public function __construct(DepartmentServiceInterface $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    public function getDepartmentById(int $id): ?array
    {
        return $this->departmentService->show($id)->toArray();
    }

    public function getAllDepartments(): array
    {
        return $this->departmentService->get()->toArray();
    }
}
