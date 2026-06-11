<?php

namespace Modules\Commodity\Impl\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Commodity\Client\CommodityClientInterface;
use Modules\Commodity\Impl\Services\CommodityClient;

class CommodityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CommodityClientInterface::class, CommodityClient::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');

        if (file_exists(__DIR__.'/../../routes/api.php')) {
            $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        }
    }
}
