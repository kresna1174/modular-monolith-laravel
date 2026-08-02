<?php

namespace Modules\User\Impl\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\User\Client\UserClientInterface;
use Modules\User\Impl\Services\Clients\UserImplService;

class UserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(UserClientInterface::class, UserImplService::class);
        $this->app->bind(\Modules\User\Client\Repositories\Interfaces\UserRepositoryInterface::class, \Modules\User\Impl\Repositories\UserRepository::class);
    }
}

?>
