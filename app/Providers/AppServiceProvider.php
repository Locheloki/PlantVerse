<?php

namespace App\Providers;

use Illuminate\Config\Repository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register the config repository
        $this->app->singleton('config', function ($app) {
            $repository = new Repository();

            // Load all config files
            foreach (glob(config_path('*.php')) as $file) {
                if (basename($file) === 'app.php.bak') continue; // Skip backup files
                $key = basename($file, '.php');
                $repository->set($key, require $file);
            }

            return $repository;
        });
    }

    public function boot(): void
    {
        //
    }
}
