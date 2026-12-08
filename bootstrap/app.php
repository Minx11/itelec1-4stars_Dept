<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

/*
|--------------------------------------------------------------------------
| Application Bootstrap
|--------------------------------------------------------------------------
| This file creates and configures the Laravel application instance.
| It is loaded by public/index.php and by the artisan command line tool.
*/

return Application::configure(basePath: dirname(__DIR__))
      // Register the route files and the health check endpoint
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Example: add global middleware
        // $middleware->append(\App\Http\Middleware\ExampleMiddleware::class);

        // Example: add middleware to the "web" group
        // $middleware->web(append: [\App\Http\Middleware\ExampleMiddleware::class]);

        // Example: create a middleware alias for use in routes
        // $middleware->alias(['admin' => \App\Http\Middleware\AdminOnly::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Example: stop reporting a certain exception
        // $exceptions->dontReport(\App\Exceptions\CustomException::class);

        // Example: customize how an exception is rendered
        // $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e) {
        //     return response()->json(['message' => 'Please log in.'], 401);
        // });
    })->create();
