<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($this->app->runningInConsole()) {
            $seederPaths = glob(base_path('modules/*/impl/database*/seeders/*.php'));

            if ($seederPaths) {
                foreach ($seederPaths as $path) {
                    require_once $path;
                }
            }
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Fallback for MasterData Client Interfaces
        if (!$this->app->bound(\Modules\MasterData\Client\DepartmentClientInterface::class)) {
            $this->app->singleton(\Modules\MasterData\Client\DepartmentClientInterface::class, \Modules\MasterData\Client\Stubs\StubDepartmentClient::class);
        }
        if (!$this->app->bound(\Modules\MasterData\Client\PositionClientInterface::class)) {
            $this->app->singleton(\Modules\MasterData\Client\PositionClientInterface::class, \Modules\MasterData\Client\Stubs\StubPositionClient::class);
        }
        if (!$this->app->bound(\Modules\MasterData\Client\DivisionClientInterface::class)) {
            $this->app->singleton(\Modules\MasterData\Client\DivisionClientInterface::class, \Modules\MasterData\Client\Stubs\StubDivisionClient::class);
        }
        if (!$this->app->bound(\Modules\MasterData\Client\RoleClientInterface::class)) {
            $this->app->singleton(\Modules\MasterData\Client\RoleClientInterface::class, \Modules\MasterData\Client\Stubs\StubRoleClient::class);
        }

        // Fallback for User Client Interfaces
        if (!$this->app->bound(\Modules\User\Client\UserClientInterface::class)) {
            $this->app->singleton(\Modules\User\Client\UserClientInterface::class, \Modules\User\Client\Stubs\StubUserClient::class);
        }
        if (!$this->app->bound(\Modules\User\Client\Repositories\Interfaces\UserRepositoryInterface::class)) {
            $this->app->bind(\Modules\User\Client\Repositories\Interfaces\UserRepositoryInterface::class, \Modules\User\Client\Stubs\StubUserRepository::class);
        }

        // Fallback for Rbac Client Interfaces
        if (!$this->app->bound(\Modules\Rbac\Client\RbacClientInterface::class)) {
            $this->app->singleton(\Modules\Rbac\Client\RbacClientInterface::class, \Modules\Rbac\Client\Stubs\StubRbacClient::class);
        }

        // Fallback for Approval Client Interfaces
        if (!$this->app->bound(\Modules\Approval\Client\ApprovalClientInterface::class)) {
            $this->app->singleton(\Modules\Approval\Client\ApprovalClientInterface::class, \Modules\Approval\Client\Stubs\StubApprovalClient::class);
        }
    }
}
