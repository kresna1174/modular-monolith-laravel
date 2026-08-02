<?php

namespace Modules\MasterData\Client;

interface RoleClientInterface
{
    /**
     * Check if a role exists by its ID.
     *
     * @param int $id
     * @return bool
     */
    public function exists(int $id): bool;
}

?>
