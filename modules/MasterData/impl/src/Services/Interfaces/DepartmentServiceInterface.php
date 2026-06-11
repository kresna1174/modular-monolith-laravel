<?php

namespace Modules\MasterData\Impl\Services\Interfaces;

interface DepartmentServiceInterface
{
    public function get();

    public function show(int $id);

    public function store(array $data);

    public function update(int $id, array $data);

    public function delete(int $id);
}
