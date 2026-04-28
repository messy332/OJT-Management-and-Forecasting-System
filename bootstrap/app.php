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
    ->withMiddleware(function (Middleware $middleware): void {
        // Register route middleware aliases
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'hte-admin' => \App\Http\Middleware\HteAdminMiddleware::class,
            'hte-or-admin' => \App\Http\Middleware\HteOrAdminMiddleware::class,
            'supervisor' => \App\Http\Middleware\SupervisorMiddleware::class,
            'coordinator' => \App\Http\Middleware\CoordinatorMiddleware::class,
            'supervisor-or-admin' => \App\Http\Middleware\SupervisorOrAdminMiddleware::class,
            'coordinator-or-admin' => \App\Http\Middleware\CoordinatorOrAdminMiddleware::class,
            'student' => \App\Http\Middleware\StudentMiddleware::class,
            'student-manager' => \App\Http\Middleware\StudentManagerMiddleware::class,
            'prevent-back-history' => \App\Http\Middleware\PreventBackHistory::class,
            'check-password-change' => \App\Http\Middleware\CheckPasswordChange::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
