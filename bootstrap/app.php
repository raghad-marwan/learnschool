<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\CheekTry;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\CheekTryMiddleware ;
use App\Http\Middleware\IsStudent;
use App\Http\Middleware\IsTeacher;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'teacher' => IsTeacher::class,
            'admin' => IsAdmin::class,
            'student'=>IsStudent::class ,
            'try' => CheekTry::class ,
        ]);
        //

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
