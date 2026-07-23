<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\MasterUserRepositoryInterface;
use App\Repositories\Eloquent\MasterUserRepository;
use App\Repositories\Interfaces\MasterRoleRepositoryInterface;
use App\Repositories\Eloquent\MasterRoleRepository;
use App\Repositories\Interfaces\MasterPermissionRepositoryInterface;
use App\Repositories\Eloquent\MasterPermissionRepository;
use App\Repositories\Interfaces\MasterMenuSidebarRepositoryInterface;
use App\Repositories\Eloquent\MasterMenuSidebarRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(MasterUserRepositoryInterface::class, MasterUserRepository::class);
        $this->app->bind(MasterRoleRepositoryInterface::class, MasterRoleRepository::class);
        $this->app->bind(MasterPermissionRepositoryInterface::class, MasterPermissionRepository::class);
        $this->app->bind(MasterMenuSidebarRepositoryInterface::class, MasterMenuSidebarRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
