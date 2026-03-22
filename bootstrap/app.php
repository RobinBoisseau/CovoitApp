<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Définition des alias pour les utiliser dans web.php
        $middleware->alias([
            'has.car'    => \App\Http\Middleware\EnsureHasCar::class,
            'has.campus' => \App\Http\Middleware\EnsureHasCampus::class,
            'not.bus'    => \App\Http\Middleware\CheckCarNotBus::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();