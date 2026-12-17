<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        // Registramos /health nosotros para devolver texto plano. Al no usar
        // el grupo "web", no inicia sesión ni consulta la base de datos.
        health: null,
        then: function (): void {
            Route::get('/health', fn () => response('OK', 200)
                ->header('Content-Type', 'text/plain'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // El healthcheck tampoco debe depender del store de mantenimiento (BD).
        $middleware->preventRequestsDuringMaintenance(except: ['/health']);

        // Las IP/CIDR se leen en AppServiceProvider desde config('app.trusted_proxies'),
        // que ya está disponible allí y sigue funcionando con `config:cache`.
        $middleware->trustProxies(headers:
            Request::HEADER_X_FORWARDED_FOR
            | Request::HEADER_X_FORWARDED_HOST
            | Request::HEADER_X_FORWARDED_PORT
            | Request::HEADER_X_FORWARDED_PROTO
            | Request::HEADER_X_FORWARDED_AWS_ELB,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
