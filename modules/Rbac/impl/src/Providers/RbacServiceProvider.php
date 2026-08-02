<?php

namespace Modules\Rbac\Impl\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Rbac\Client\RbacClientInterface;
use Modules\Rbac\Impl\Repositories\Interfaces\PermissionRepositoryInterface;
use Modules\Rbac\Impl\Repositories\PermissionRepository;
use Modules\Rbac\Impl\Repositories\Interfaces\MenuRepositoryInterface;
use Modules\Rbac\Impl\Repositories\MenuRepository;
use Modules\Rbac\Impl\Services\Clients\RbacImplService;
use Modules\Rbac\Impl\Services\Interfaces\PermissionServiceInterface;
use Modules\Rbac\Impl\Services\Internal\PermissionService;
use Modules\Rbac\Impl\Services\Interfaces\MenuServiceInterface;
use Modules\Rbac\Impl\Services\Internal\MenuService;

class RbacServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(RbacClientInterface::class, RbacImplService::class);

        $this->app->bind(PermissionRepositoryInterface::class, function ($app) {
            return new PermissionRepository();
        });
        $this->app->bind(PermissionServiceInterface::class, function ($app) {
            return new PermissionService(
                $app->make(PermissionRepositoryInterface::class)
            );
        });

        $this->app->bind(MenuRepositoryInterface::class, function ($app) {
            return new MenuRepository();
        });
        $this->app->bind(MenuServiceInterface::class, function ($app) {
            return new MenuService(
                $app->make(MenuRepositoryInterface::class)
            );
        });
    }

    public function boot(): void
    {
        // Register Middleware alias
        $router = $this->app['router'];
        $router->aliasMiddleware('rbac.permission', \Modules\Rbac\Impl\Http\Middleware\CheckPermission::class);

        // Load Routes
        if (file_exists(__DIR__.'/../../routes/api.php')) {
            $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        }

        // Load Migrations
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
    }
}

?>
