<?php

namespace Modules\Vendor\Impl\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Approval\Client\ApprovalClientInterface;
use Modules\Vendor\Client\VendorClientInterface;
use Modules\Vendor\Impl\Repositories\Interfaces\VendorRepositoryInterface;
use Modules\Vendor\Impl\Repositories\VendorRepository;
use Modules\Vendor\Impl\Services\Clients\VendorImplService;
use Modules\Vendor\Impl\Services\Interfaces\VendorServiceInterface;
use Modules\Vendor\Impl\Services\Internal\VendorService;

class VendorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(VendorClientInterface::class, VendorImplService::class);

        $this->app->bind(VendorRepositoryInterface::class, function ($app) {
            return new VendorRepository();
        });

        $this->app->bind(VendorServiceInterface::class, function ($app) {
            return new VendorService(
                $app->make(VendorRepositoryInterface::class),
                $app->make(ApprovalClientInterface::class)
            );
        });
    }

    public function boot(): void
    {
        // Load Routes
        if (file_exists(__DIR__.'/../../routes/api.php')) {
            $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        }

        // Load Migrations
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
    }
}

?>
