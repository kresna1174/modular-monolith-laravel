<?php

namespace Modules\User\Impl\Services\Clients;

use Modules\User\Client\UserClientInterface;
use Modules\User\Client\Repositories\Interfaces\UserRepositoryInterface;

class UserImplService implements UserClientInterface
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Create a new user record.
     */
    public function createUser(array $data): array
    {
        $user = $this->userRepository->store($data);

        return $user->toArray();
    }

    /**
     * Delete user by UUID.
     */
    public function deleteUserByUuid(string $uuid): bool
    {
        return $this->userRepository->deleteByUuid($uuid);
    }
}

?>
