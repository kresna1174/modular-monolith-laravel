<?php

namespace Modules\MasterData\Client;

interface DivisionClientInterface
{
    /**
     * Check if a division exists by its ID.
     *
     * @param int $id
     * @return bool
     */
    public function exists(int $id): bool;
}

?>
