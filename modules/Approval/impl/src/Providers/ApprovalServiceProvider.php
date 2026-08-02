<?php

namespace Modules\Approval\Impl\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Approval\Client\ApprovalClientInterface;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRequestHistoryRepositoryInterface;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRequestRepositoryInterface;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRequestUserRepositoryInterface;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRuleRepositoryInterface;
use Modules\Approval\Impl\Repositories\ApprovalRequestHistoryRepository;
use Modules\Approval\Impl\Repositories\ApprovalRequestRepository;
use Modules\Approval\Impl\Repositories\ApprovalRequestUserRepository;
use Modules\Approval\Impl\Repositories\ApprovalRuleRepository;
use Modules\Approval\Impl\Services\Clients\ApprovalImplService;

class ApprovalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ApprovalClientInterface::class, ApprovalImplService::class);

        // Bind Repositories to Interfaces
        $this->app->bind(ApprovalRuleRepositoryInterface::class, ApprovalRuleRepository::class);
        $this->app->bind(ApprovalRequestRepositoryInterface::class, ApprovalRequestRepository::class);
        $this->app->bind(ApprovalRequestUserRepositoryInterface::class, ApprovalRequestUserRepository::class);
        $this->app->bind(ApprovalRequestHistoryRepositoryInterface::class, ApprovalRequestHistoryRepository::class);
    }

    public function boot(): void
    {
        // Load Migrations
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
    }
}

?>
