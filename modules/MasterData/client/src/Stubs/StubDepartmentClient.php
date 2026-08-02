<?php

namespace Modules\MasterData\Client\Stubs;

use Modules\MasterData\Client\DepartmentClientInterface;

class StubDepartmentClient implements DepartmentClientInterface
{
    public function exists(int $id): bool
    {
        return true;
    }
}

?>
