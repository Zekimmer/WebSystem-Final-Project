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
        // Render (and most PaaS hosts) terminate TLS at a reverse proxy and
        // forward plain HTTP to the app container, signaling the original
        // scheme via X-Forwarded-Proto. Without trusting that proxy, Laravel
        // thinks every request is HTTP and generates http:// URLs for
        // everything -- including form actions -- which browsers then flag
        // as "this form is not secure" on an otherwise HTTPS page.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
