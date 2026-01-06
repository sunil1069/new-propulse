<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CustomerAuthMiddleware;
use App\Http\Middleware\UpdateLastSeen;
use App\Http\Middleware\SetLocale;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
     ->withMiddleware(fn (Middleware $middleware) => $middleware->alias([
	 'mongo.permission' => \App\Http\Middleware\MongoPermissionMiddleware::class,
	 'auth.customer' => CustomerAuthMiddleware::class,
     'update.last.seen' => UpdateLastSeen::class, 
        
    ]))

     ->withMiddleware(function (Middleware $middleware) {
        // Option A: add to the 'web' group (recommended for UI localization)
        $middleware->appendToGroup('web', SetLocale::class);
        $middleware->appendToGroup('web', UpdateLastSeen::class);
        // Option B: make an alias and use per-route if you prefer
        // $middleware->alias([
        //   'locale' => SetLocale::class,
        // ]);

        // Option C: run for every request (global)
        // $middleware->prepend(SetLocale::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
