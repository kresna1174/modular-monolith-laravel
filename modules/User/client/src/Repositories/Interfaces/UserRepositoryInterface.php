<?php

namespace Modules\User\Client\Repositories\Interfaces;

interface UserRepositoryInterface
{
    /**
     * Find user by username.
     *
     * @param string $username
     * @return mixed
     */
    public function findByUsername(string $username);

    /**
     * Store a new user record.
     *
     * @param array $data
     * @return mixed
     */
    public function store(array $data);

    /**
     * Delete user by UUID.
     *
     * @param string $uuid
     * @return bool
     */
    public function deleteByUuid(string $uuid): bool;
}
