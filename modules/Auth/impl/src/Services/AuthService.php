<?php

namespace Modules\Auth\Impl\Services;

use Modules\Auth\Impl\Repositories\Interfaces\AuthRepositoryInterface;
use Modules\Auth\Impl\Services\Interfaces\AuthServiceInterface;
use Modules\Auth\Impl\Validations\AuthValidation;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Firebase\JWT\JWT;

class AuthService implements AuthServiceInterface
{
    protected AuthRepositoryInterface $repository;

    public function __construct(AuthRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function validation($params = [])
    {
        return new AuthValidation($params);
    }

    public function token($params = []): array
    {
        $this->validation($params)->validate();
        $user = $this->repository->model()->where('name', $params['name'])->first();
        if (! $user) {
            throw new NotFoundHttpException('data not found');
        }

        $secretKey = config('params.jwt.secret_key');
        $expiredTime = config('params.jwt.expired_time', '3600 seconds');

        $seconds = (int) filter_var($expiredTime, FILTER_SANITIZE_NUMBER_INT);
        if (!$seconds) {
            $seconds = 3600;
        }

        $now = time();
        $payload = [
            'iss' => config('app.url'),
            'sub' => $user->name,
            'iat' => $now,
            'exp' => $now + $seconds,
            'typ' => 'USER',
        ];

        $token = JWT::encode($payload, $secretKey, 'HS256');

        return [
            'token' => $token,
            'name' => $user->name,
            'email' => $user->email,
        ];
    }
}

?>
