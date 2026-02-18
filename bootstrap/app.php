<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$builder = Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        \Illuminate\Database\DatabaseServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
        App\Providers\AppServiceProvider::class,
    ])
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    });

$app = $builder->create();

if (!$app->has('config')) {
    $app->singleton('config', function ($app) {
        $repository = new \Illuminate\Config\Repository();
        $configPath = dirname(__DIR__) . '/config';
        if (is_dir($configPath)) {
            foreach (glob($configPath . '/*.php') as $file) {
                if (basename($file) === 'app.php.bak') continue;
                $key = basename($file, '.php');
                $config = require $file;
                if (is_array($config)) {
                    $repository->set($key, $config);
                }
            }
        }
        return $repository;
    });
}

return $app;
