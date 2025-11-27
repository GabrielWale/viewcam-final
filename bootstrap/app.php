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

        // Alias Middleware
        $middleware->alias([
            'isAdmin' => \App\Http\Middleware\IsAdmin::class,
            'verified.profile' => \App\Http\Middleware\EnsureUserIsVerified::class,
            'skip-csrf-midtrans' => \App\Http\Middleware\SkipCsrfForMidtrans::class,
        ]);

        // Group Web
        $middleware->group('web', [
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,

            // ⬇️ Tambahkan INI sebelum ValidateCsrfToken
            'skip-csrf-midtrans',

            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
