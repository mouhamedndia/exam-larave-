<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role'        => \App\Http\Middleware\CheckRole::class,
            'type_permis' => \App\Http\Middleware\CheckTypePermis::class,
        ]);

        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo(function () {
            if (auth()->check()) {
                return match(auth()->user()->role) {
                    'admin'                  => '/admin/dashboard',
                    'policier','urbanisme','commerce' => '/agent/dashboard',
                    default                  => '/espace/dashboard',
                };
            }
            return '/login';
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
