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
        $middleware->trustProxies(at: '*');

        // [Indeks KAMI 6.19] Security headers (CSP, HSTS, X-Frame-Options, dll.) untuk semua respons.
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'admin.2fa' => \App\Http\Middleware\EnsureTwoFactorAuthenticated::class,
            'admin.idle' => \App\Http\Middleware\AdminIdleTimeout::class,
        ]);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));

        // [Indeks KAMI 6.15] Paksa ganti password sementara sebelum akses lain.
        $middleware->web(append: [
            \App\Http\Middleware\EnsurePasswordIsChanged::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
