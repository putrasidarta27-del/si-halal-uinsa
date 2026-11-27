<?php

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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
        $middleware->redirectGuestsTo(function (?Request $request = null) {
            $request = $request ?? request();
            $cookieName = config('session.cookie') ?? 'si_halal_lph_session';

            $hasSessionCookie = ($request && (
                $request->hasCookie($cookieName) ||
                $request->cookies->has($cookieName) ||
                $request->hasCookie('laravel_session') ||
                $request->cookies->has('laravel_session')
            )) || isset($_COOKIE[$cookieName]) || isset($_COOKIE['laravel_session']);

            if ($hasSessionCookie) {
                return route('sesi.berakhir');
            }

            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
