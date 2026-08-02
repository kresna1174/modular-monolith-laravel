<?php

namespace App\Repositories\Interfaces;

interface VendorUserRepositoryInterface
{
    /**
     * Find vendor user by email.
     *
     * @param string $email
     * @return mixed
     */
    public function findByEmail(string $email);
}
