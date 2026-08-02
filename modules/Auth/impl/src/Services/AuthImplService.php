<?php

namespace Modules\Auth\Impl\Services;

use Modules\Auth\Client\AuthClientInterface;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthImplService implements AuthClientInterface
{
    public function verifyToken(string $token): ?array
    {
        try {
            $key = config('params.jwt.secret_key');
            $decoded = JWT::decode($token, new Key($key, 'HS256'));

            // Check expiry
            if ($decoded->exp < time()) {
                return null;
            }

            return (array) $decoded;
        } catch (\Exception $e) {
            return null;
        }
    }
}

?>
