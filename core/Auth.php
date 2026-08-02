<?php

namespace Core;

use App\Models\AdmUser;
use App\Models\VndUser;
use App\Services\Interfaces\HierarchyMenuServiceInterface;
use App\Repositories\Interfaces\IntegrationClientRepositoryInterface;
use Modules\User\Client\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\UserSessionRepositoryInterface;
use App\Repositories\Interfaces\VendorUserRepositoryInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Arr;
use Illuminate\Validation\UnauthorizedException;
use Modules\Auth\Impl\Models\Users;
use Throwable;

class Auth {

    protected static $token;
    protected static $user;
    protected static $permission;
    protected static $clientId;
    protected static $clientKey;

    public static function setToken(string $token)
    {
        self::$token = $token;
    }

    public static function setUser($user)
    {
        self::$user = $user;
    }

    public static function setClient(string $clientId, string $clientKey)
    {
        self::$clientId = $clientId;
        self::$clientKey = $clientKey;
    }

    public static function verify($token = null)
    {
        if (empty($token)) {
            $token = empty(self::$token) ? request()->bearerToken() : self::$token;
        }

        if (!$token) {
            $clientId ??= request()->header('API-CLIENT-ID');
            $clientId ??= self::$clientId;
            $clientKey ??= request()->header('API-CLIENT-KEY');
            $clientKey ??= self::$clientKey;

            if ($clientId && $clientKey) {
                $client = self::client($clientId, $clientKey);

                if ($client) {
                    return true;
                }
            }

            throw new UnauthorizedException('Token required.');
        }

        $now = date('Y-m-d H:i:s');
        $key = config('params.jwt.secret_key');
        $decoded = JWT::decode($token, new Key($key, 'HS256'));

        if ($decoded->exp < strtotime($now)) {
            throw new UnauthorizedException('Token expired.');
        }

        if ($decoded->iss != config('app.url')) {
            throw new UnauthorizedException('Invalid issuer token.');
        }

        if (!in_array($decoded->typ, [Users::TYPE_USER, Users::TYPE_VENDOR])) {
            throw new UnauthorizedException('Invalid user type.');
        }

        if ($decoded->typ == Users::TYPE_USER) {
            self::isSessionActive($token);
            $userRepository = app(UserRepositoryInterface::class);
            $user = $userRepository->findByUsername($decoded->sub);
        } elseif ($decoded->typ == Users::TYPE_VENDOR) {
            $userRepository = app(VendorUserRepositoryInterface::class);
            $user = $userRepository->findByEmail($decoded->sub);
        }

        if (!$user) {
            throw new UnauthorizedException('User not found.');
        }

        return true;
    }

    public static function client($clientId, $clientKey)
    {
        $userRepository = app(IntegrationClientRepositoryInterface::class);
        $user = $userRepository->findByClientIdAndKey($clientId, $clientKey);

        if ($user) {
            self::$user = $user;
            return self::$user;
        }

        return null;
    }

    public static function user($token = null)
    {
        try {
            if (empty($token)) {
                $token = empty(self::$token) ? request()->bearerToken() : self::$token;
            }

            if (self::$user) {
                return self::$user;
            }

            if ($token) {
                $key = config('params.jwt.secret_key');
                $decoded = JWT::decode($token, new Key($key, 'HS256'));
                $user = null;

                if ($decoded->typ == Users::TYPE_USER) {
                    self::isSessionActive($token);
                    $userRepository = app(UserRepositoryInterface::class);
                    $user = $userRepository->findByUsername($decoded->sub);
                } elseif ($decoded->typ == Users::TYPE_VENDOR) {
                    $userRepository = app(VendorUserRepositoryInterface::class);
                    $user = $userRepository->findByEmail($decoded->sub);
                }

                if ($user) {
                    self::$user = $user;
                    return self::$user;
                }
            }
        } catch (Throwable $e) {
            return null;
        }

        return null;
    }

    public static function isSessionActive($token = null)
    {
        // if ($token) {
        //     $key = config('params.jwt.secret_key');
        //     $decoded = JWT::decode($token, new Key($key, 'HS256'));
        //     if ($decoded->typ == Users::TYPE_USER) {
        //         $userSessionRepository = app(UserSessionRepositoryInterface::class);
        //         $session = $userSessionRepository->findBySessionId($decoded->ses);
        //         if (!$session) {
        //             throw new UnauthorizedException('Token Expired.');
        //         }
        //     }
        // }
    }

    public static function hasPermission($permission)
    {
        if (!self::$permission) {
            $hierarchyMenuService = app(HierarchyMenuServiceInterface::class);
            $menu = $hierarchyMenuService->getMenu(self::user()->employeeid, true, false);
            $menu = Arr::mapWithKeys($menu, function ($item) {
                return [$item['menu_code'] => $item];
            });
            self::$permission = $menu;
        }

        if (isset(self::$permission[$permission])) {
            return true;
        }

        return false;
    }
}
