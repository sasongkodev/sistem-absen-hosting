<?php

declare(strict_types=1);

namespace WahyuPuji\ThemeAdmin;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use WahyuPuji\ThemeAdmin\Http\Middleware\EnsureRole;

class ThemeAdminServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/theme-admin.php',
            'theme-admin'
        );
    }

    public function boot(Router $router): void
    {
        $router->aliasMiddleware('role', EnsureRole::class);

        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'theme-admin');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../../dist' => public_path(config('theme-admin.asset_path', 'vendor/theme-admin')),
            ], 'theme-admin-assets');

            $this->publishes([
                __DIR__.'/../config/theme-admin.php' => config_path('theme-admin.php'),
            ], 'theme-admin-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'theme-admin-migrations');
        }
    }
}
