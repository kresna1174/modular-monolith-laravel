<?php

namespace Modules\Vendor\Impl\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Vendor\Client\VendorClientInterface;
use Modules\Vendor\Impl\Services\VendorClient;

class VendorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(VendorClientInterface::class, VendorClient::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');

        if (file_exists(__DIR__.'/../../routes/api.php')) {
            $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        }
    }
}
