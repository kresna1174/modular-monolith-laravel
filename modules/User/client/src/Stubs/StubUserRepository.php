<?php

namespace Modules\User\Client\Stubs;

use Modules\User\Client\Repositories\Interfaces\UserRepositoryInterface;

class StubUserRepository implements UserRepositoryInterface
{
    public function findByUsername(string $username)
    {
        return null;
    }

    public function store(array $data)
    {
        return new class {
            public $id = 999;
            public $uuid = 'stub-uuid';
            public $name = 'Stub User';
            public $email = 'stub@example.com';
            public function toArray() {
                return [
                    'id' => $this->id,
                    'uuid' => $this->uuid,
                    'name' => $this->name,
                    'email' => $this->email,
                ];
            }
        };
    }

    public function deleteByUuid(string $uuid): bool
    {
        return true;
    }
}

?>
