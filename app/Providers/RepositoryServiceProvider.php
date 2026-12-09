<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\Auth\RoleRepositoryInterface;
use App\Repositories\Auth\RoleRepository;

use App\Interfaces\Auth\MenuRepositoryInterface;
use App\Repositories\Auth\MenuRepository;

use App\Interfaces\Auth\AuthRepositoryInterface;
use App\Repositories\Auth\AuthRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // auth
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(MenuRepositoryInterface::class, MenuRepository::class);
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
