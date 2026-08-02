<?php

namespace Modules\User\Client\Stubs;

use Modules\User\Client\UserClientInterface;

class StubUserClient implements UserClientInterface
{
    public function createUser(array $data): array
    {
        return [
            'id' => 999,
            'uuid' => $data['uuid'] ?? '',
            'name' => $data['name'] ?? '',
            'email' => $data['email'] ?? '',
        ];
    }

    public function deleteUserByUuid(string $uuid): bool
    {
        return true;
    }
}

?>
