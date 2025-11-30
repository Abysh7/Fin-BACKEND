<?php
// bootstrap/app.php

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
        // Registramos los alias
        $middleware->alias([
            'role.artista' => \App\Http\Middleware\CheckArtistRole::class,
            'role.admin'   => \App\Http\Middleware\CheckAdminRole::class, // <-- AÑADIDO
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();