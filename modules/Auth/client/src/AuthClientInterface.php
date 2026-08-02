<?php

namespace Modules\Auth\Client;

interface AuthClientInterface
{
    public function verifyToken(string $token): ?array;
}

?>
