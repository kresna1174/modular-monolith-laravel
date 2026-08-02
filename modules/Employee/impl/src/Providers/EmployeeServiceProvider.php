<?php

namespace Modules\Employee\Impl\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Employee\Client\EmployeeClientInterface;
use Modules\Employee\Impl\Repositories\EmployeeRepository;
use Modules\Employee\Impl\Repositories\Interfaces\EmployeeRepositoryInterface;
use Modules\Employee\Impl\Services\Clients\EmployeeImplService;
use Modules\Employee\Impl\Services\Internal\EmployeeService;
use Modules\Employee\Impl\Services\Interfaces\EmployeeServiceInterface;

class EmployeeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(EmployeeClientInterface::class, EmployeeImplService::class);

        $this->app->bind(EmployeeRepositoryInterface::class, function ($app) {
            return new EmployeeRepository();
        });

        $this->app->bind(EmployeeServiceInterface::class, function ($app) {
            return new EmployeeService(
                $app->make(EmployeeRepositoryInterface::class),
                $app->make(\Modules\User\Client\UserClientInterface::class)
            );
        });
    }

    public function boot(): void
    {
        if (file_exists(__DIR__.'/../../routes/api.php')) {
            $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        }

        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
    }
}
