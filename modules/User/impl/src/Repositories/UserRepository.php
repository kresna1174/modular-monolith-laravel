<?php

namespace Modules\User\Impl\Repositories;

use Illuminate\Support\Str;
use Modules\User\Impl\Models\User;
use Modules\User\Client\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    /**
     * Find user by username (name).
     */
    public function findByUsername(string $username)
    {
        return User::where('name', $username)->first();
    }

    /**
     * Store a new user record.
     */
    public function store(array $data)
    {
        return User::create([
            'uuid' => $data['uuid'] ?? (string) Str::uuid(),
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password'] ?? 'password123'),
            'created_by' => $data['created_by'] ?? null,
        ]);
    }

    /**
     * Delete user by UUID.
     */
    public function deleteByUuid(string $uuid): bool
    {
        $user = User::where('uuid', $uuid)->first();
        if ($user) {
            return (bool) $user->delete();
        }
        return false;
    }
}

?>
