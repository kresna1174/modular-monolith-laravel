<?php

namespace Modules\MasterData\Impl\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\MasterData\Client\DepartmentClientInterface;
use Modules\MasterData\Client\DivisionClientInterface;
use Modules\MasterData\Client\PositionClientInterface;
use Modules\MasterData\Client\RoleClientInterface;
use Modules\MasterData\Impl\Repositories\DepartmentRepository;
use Modules\MasterData\Impl\Repositories\DivisionRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\DepartmentRepositoryInterface;
use Modules\MasterData\Impl\Repositories\Interfaces\DivisionRepositoryInterface;
use Modules\MasterData\Impl\Repositories\Interfaces\PositionRepositoryInterface;
use Modules\MasterData\Impl\Repositories\Interfaces\RoleRepositoryInterface;
use Modules\MasterData\Impl\Repositories\PositionRepository;
use Modules\MasterData\Impl\Repositories\RoleRepository;
use Modules\MasterData\Impl\Services\Clients\DepartmentImplService;
use Modules\MasterData\Impl\Services\Clients\DivisionImplService;
use Modules\MasterData\Impl\Services\Clients\PositionImplService;
use Modules\MasterData\Impl\Services\Clients\RoleImplService;
use Modules\MasterData\Impl\Services\Internal\DepartmentService;
use Modules\MasterData\Impl\Services\Interfaces\DepartmentServiceInterface;
use Modules\MasterData\Impl\Services\Interfaces\DivisionServiceInterface;
use Modules\MasterData\Impl\Services\Interfaces\PositionServiceInterface;
use Modules\MasterData\Impl\Services\Interfaces\RoleServiceInterface;
use Modules\MasterData\Impl\Services\Internal\DivisionService;
use Modules\MasterData\Impl\Services\Internal\PositionService;
use Modules\MasterData\Impl\Services\Internal\RoleService;

class MasterDataServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DepartmentClientInterface::class, function ($app) {
            return new DepartmentImplService(
                $app->make(DepartmentRepositoryInterface::class),
            );
        });
        $this->app->singleton(PositionClientInterface::class, function ($app) {
            return new PositionImplService(
                $app->make(PositionRepositoryInterface::class),
            );
        });
        $this->app->singleton(DivisionClientInterface::class, function ($app) {
            return new DivisionImplService(
                $app->make(DivisionRepositoryInterface::class),
            );
        });
        $this->app->singleton(RoleClientInterface::class, function ($app) {
            return new RoleImplService(
                $app->make(RoleRepositoryInterface::class),
            );
        });

        // Department
        $this->app->bind(DepartmentRepositoryInterface::class, function ($app) {
            return new DepartmentRepository();
        });
        $this->app->bind(DepartmentServiceInterface::class, function ($app) {
            return new DepartmentService(
                $app->make(DepartmentRepositoryInterface::class),
            );
        });

        // Position
        $this->app->bind(PositionRepositoryInterface::class, function ($app) {
            return new PositionRepository();
        });
        $this->app->bind(PositionServiceInterface::class, function ($app) {
            return new PositionService(
                $app->make(PositionRepositoryInterface::class)
            );
        });

        // Division
        $this->app->bind(DivisionRepositoryInterface::class, function ($app) {
            return new DivisionRepository();
        });
        $this->app->bind(DivisionServiceInterface::class, function ($app) {
            return new DivisionService(
                $app->make(DivisionRepositoryInterface::class)
            );
        });

        // Role
        $this->app->bind(RoleRepositoryInterface::class, function ($app) {
            return new RoleRepository();
        });
        $this->app->bind(RoleServiceInterface::class, function ($app) {
            return new RoleService(
                $app->make(RoleRepositoryInterface::class)
            );
        });

        // BentukUsaha
        $this->app->bind(\Modules\MasterData\Impl\Repositories\Interfaces\BentukUsahaRepositoryInterface::class, \Modules\MasterData\Impl\Repositories\BentukUsahaRepository::class);
        $this->app->bind(\Modules\MasterData\Impl\Services\Interfaces\BentukUsahaServiceInterface::class, \Modules\MasterData\Impl\Services\Internal\BentukUsahaService::class);

        // BadanUsaha
        $this->app->bind(\Modules\MasterData\Impl\Repositories\Interfaces\BadanUsahaRepositoryInterface::class, \Modules\MasterData\Impl\Repositories\BadanUsahaRepository::class);
        $this->app->bind(\Modules\MasterData\Impl\Services\Interfaces\BadanUsahaServiceInterface::class, \Modules\MasterData\Impl\Services\Internal\BadanUsahaService::class);

        // KegiatanUsaha
        $this->app->bind(\Modules\MasterData\Impl\Repositories\Interfaces\KegiatanUsahaRepositoryInterface::class, \Modules\MasterData\Impl\Repositories\KegiatanUsahaRepository::class);
        $this->app->bind(\Modules\MasterData\Impl\Services\Interfaces\KegiatanUsahaServiceInterface::class, \Modules\MasterData\Impl\Services\Internal\KegiatanUsahaService::class);

        // JenisKegiatanUsaha
        $this->app->bind(\Modules\MasterData\Impl\Repositories\Interfaces\JenisKegiatanUsahaRepositoryInterface::class, \Modules\MasterData\Impl\Repositories\JenisKegiatanUsahaRepository::class);
        $this->app->bind(\Modules\MasterData\Impl\Services\Interfaces\JenisKegiatanUsahaServiceInterface::class, \Modules\MasterData\Impl\Services\Internal\JenisKegiatanUsahaService::class);

        // Country
        $this->app->bind(\Modules\MasterData\Impl\Repositories\Interfaces\CountryRepositoryInterface::class, \Modules\MasterData\Impl\Repositories\CountryRepository::class);
        $this->app->bind(\Modules\MasterData\Impl\Services\Interfaces\CountryServiceInterface::class, \Modules\MasterData\Impl\Services\Internal\CountryService::class);

        // Province
        $this->app->bind(\Modules\MasterData\Impl\Repositories\Interfaces\ProvinceRepositoryInterface::class, \Modules\MasterData\Impl\Repositories\ProvinceRepository::class);
        $this->app->bind(\Modules\MasterData\Impl\Services\Interfaces\ProvinceServiceInterface::class, \Modules\MasterData\Impl\Services\Internal\ProvinceService::class);

        // City
        $this->app->bind(\Modules\MasterData\Impl\Repositories\Interfaces\CityRepositoryInterface::class, \Modules\MasterData\Impl\Repositories\CityRepository::class);
        $this->app->bind(\Modules\MasterData\Impl\Services\Interfaces\CityServiceInterface::class, \Modules\MasterData\Impl\Services\Internal\CityService::class);
    }

    public function boot(): void
    {
        if (file_exists(__DIR__.'/../../routes/api.php')) {
            $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        }

        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([
                \Modules\MasterData\Impl\Commands\SeedLocationsCommand::class,
            ]);
        }
    }
}

?>
