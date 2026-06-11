<?php

namespace Modules\MasterData\Impl\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\MasterData\Client\MasterDataClientInterface;
use Modules\MasterData\Impl\Services\DepartmentService;
use Modules\MasterData\Impl\Services\Interfaces\DepartmentServiceInterface;
use Modules\MasterData\Impl\Services\MasterDataClient;

class MasterDataServiceProvider extends ServiceProvider
{
    public function register(): void
    {

        $this->app->bind(DepartmentServiceInterface::class, function ($app) {
            return new DepartmentService;
        });

        $this->app->bind(MasterDataClientInterface::class, function ($app) {
            return new MasterDataClient(
                $app->make(DepartmentServiceInterface::class),
            );
        });
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');

        if (file_exists(__DIR__.'/../../routes/api.php')) {
            $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        }
    }
}
