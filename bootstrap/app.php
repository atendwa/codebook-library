<?php

use App\Http\OnlyThisComputer;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    // Without the "web" group: nothing here needs a session or a cookie.
    ->withRouting(using: fn () => require __DIR__.'/../routes/web.php')
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(OnlyThisComputer::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {})
    ->create();
