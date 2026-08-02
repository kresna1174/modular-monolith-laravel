<?php

namespace Modules\MasterData\Client\Stubs;

use Modules\MasterData\Client\DivisionClientInterface;

class StubDivisionClient implements DivisionClientInterface
{
    public function exists(int $id): bool
    {
        return true;
    }
}

?>
