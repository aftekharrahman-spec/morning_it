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
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'student' => \App\Http\Middleware\StudentMiddleware::class,
            'instructor' => \App\Http\Middleware\InstructorMiddleware::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\AffiliateTrackingMiddleware::class,
            \App\Http\Middleware\LiveVisitorTrackingMiddleware::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'uddoktapay/webhook',
            'api/uddoktapay/webhook',
            'newsletter/subscribe',
            'register/verify-nid',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
