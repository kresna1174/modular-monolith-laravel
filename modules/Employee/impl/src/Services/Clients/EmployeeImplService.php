<?php

namespace Modules\Employee\Impl\Services\Clients;

use Modules\Employee\Client\EmployeeClientInterface;
use Modules\Employee\Impl\Repositories\Interfaces\EmployeeRepositoryInterface;
use Modules\Employee\Impl\Models\EmployeeRole;

class EmployeeImplService implements EmployeeClientInterface
{
    protected EmployeeRepositoryInterface $repository;

    public function __construct(EmployeeRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get list of Role IDs assigned to an employee by their UUID.
     */
    public function getRoleIdsByEmployeeUuid(string $uuid): array
    {
        $employee = $this->repository->model()->where('uuid', $uuid)->first();
        if (!$employee) {
            return [];
        }

        return EmployeeRole::where('employee_id', $employee->id)->pluck('role_id')->toArray();
    }
}

?>
