<?php

namespace Modules\Auth\Impl\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Auth\Client\AuthClientInterface;
use Modules\Auth\Impl\Repositories\AuthRepository;
use Modules\Auth\Impl\Repositories\Interfaces\AuthRepositoryInterface;
use Modules\Auth\Impl\Services\AuthImplService;
use Modules\Auth\Impl\Services\AuthService;
use Modules\Auth\Impl\Services\Interfaces\AuthServiceInterface;

class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AuthClientInterface::class, AuthImplService::class);

        $this->app->bind(AuthRepositoryInterface::class, function ($app) {
            return new AuthRepository();
        });

        $this->app->bind(\App\Repositories\Interfaces\VendorUserRepositoryInterface::class, \Modules\Auth\Impl\Repositories\VendorUserRepository::class);

        $this->app->bind(AuthServiceInterface::class, function ($app) {
            return new AuthService(
                $app->make(AuthRepositoryInterface::class),
            );
        });
    }

    public function boot(): void
    {
        if (file_exists(__DIR__.'/../../routes/api.php')) {
            $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        }
    }
}
