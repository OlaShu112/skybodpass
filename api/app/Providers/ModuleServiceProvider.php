<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Auto-discovers every module under app/Modules and registers its
 * Routes/api.php (prefixed /api) and Database/Migrations.
 */
class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        foreach (glob(app_path('Modules/*'), GLOB_ONLYDIR) as $module) {
            if (is_dir($migrations = $module.'/Database/Migrations')) {
                $this->loadMigrationsFrom($migrations);
            }

            if (is_file($routes = $module.'/Routes/api.php')) {
                Route::middleware('api')->prefix('api')->group($routes);
            }
        }
    }
}
