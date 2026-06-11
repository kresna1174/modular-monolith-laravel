<?php

namespace Modules\Procurement\Impl\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Procurement\Client\ProcurementClientInterface;
use Modules\Procurement\Impl\Services\ProcurementClient;

class ProcurementServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ProcurementClientInterface::class, ProcurementClient::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');

        if (file_exists(__DIR__.'/../../routes/api.php')) {
            $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        }
    }
}
