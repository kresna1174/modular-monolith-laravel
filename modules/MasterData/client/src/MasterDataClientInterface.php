<?php

namespace Modules\MasterData\Client;

interface MasterDataClientInterface
{
    public function getDepartmentById(int $id): ?array;

    public function getAllDepartments(): array;
}
