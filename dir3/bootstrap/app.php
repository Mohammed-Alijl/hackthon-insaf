<?php

use App\Http\Middleware\EnsureLawyerRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'lawyer' => EnsureLawyerRole::class,
        ]);
        $middleware->redirectGuestsTo(fn (Request $request) => '/lawyer/login');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash([
            'phone', 'description', 'incident_date', 'reporter_name', 'reporter_phone',
            'contact_consent', 'decision_reason', 'evidences', 'email',
        ]);
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
