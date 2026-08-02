<?php

namespace Modules\MasterData\Client\Stubs;

use Modules\MasterData\Client\RoleClientInterface;

class StubRoleClient implements RoleClientInterface
{
    public function exists(int $id): bool
    {
        return true;
    }
}

?>
