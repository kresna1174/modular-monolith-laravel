<?php

namespace Modules\MasterData\Client\Stubs;

use Modules\MasterData\Client\PositionClientInterface;

class StubPositionClient implements PositionClientInterface
{
    public function exists(int $id): bool
    {
        return true;
    }
}

?>
