<?php

namespace Modules\User\Client;

interface UserClientInterface
{
    /**
     * Create a new user record.
     *
     * @param array $data
     * @return array
     */
    public function createUser(array $data): array;

    /**
     * Delete user by UUID.
     *
     * @param string $uuid
     * @return bool
     */
    public function deleteUserByUuid(string $uuid): bool;
}

?>
