<?php

namespace Modules\Auth\Impl\Services\Interfaces;

interface AuthServiceInterface
{
    public function token(array $params): array;
}

?>
