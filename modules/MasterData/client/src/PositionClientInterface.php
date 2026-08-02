<?php

namespace Modules\MasterData\Client;

interface PositionClientInterface
{
    /**
     * Check if a position exists by its ID.
     *
     * @param int $id
     * @return bool
     */
    public function exists(int $id): bool;
}

?>
