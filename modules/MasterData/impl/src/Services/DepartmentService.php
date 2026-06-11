<?php

namespace Modules\MasterData\Impl\Services;

use Illuminate\Support\Collection;
use Modules\MasterData\Impl\Models\Department;
use Modules\MasterData\Impl\Services\Interfaces\DepartmentServiceInterface;

class DepartmentService implements DepartmentServiceInterface
{
    public function get(): Collection
    {
        return Department::all();
    }

    public function show(int $id): Department
    {
        return Department::find($id);
    }

    public function store(array $data): Department
    {
        return Department::create($data);
    }

    public function update(int $id, array $data): Department
    {
        $department = Department::find($id);
        $department->update($data);

        return $department;
    }

    public function delete(int $id): bool
    {
        $department = Department::find($id);

        return $department->delete();
    }
}
