<?php

namespace Modules\MasterData\Client;

interface DepartmentClientInterface
{
    /**
     * Check if a department exists by its ID.
     *
     * @param int $id
     * @return bool
     */
    public function exists(int $id): bool;
}

?>
