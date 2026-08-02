<?php

namespace Modules\Auth\Impl\Repositories;

use App\Models\VndUser;
use App\Repositories\Interfaces\VendorUserRepositoryInterface;

class VendorUserRepository implements VendorUserRepositoryInterface
{
    /**
     * Find vendor user by email.
     */
    public function findByEmail(string $email)
    {
        return VndUser::where('email', $email)->first();
    }
}
