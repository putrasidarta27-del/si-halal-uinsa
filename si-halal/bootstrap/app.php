<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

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
        $exceptions->respond(function (Response $response, \Throwable $e, Request $request) {
            $isTokenMismatch = $e instanceof TokenMismatchException
                || ($e instanceof HttpExceptionInterface && $e->getStatusCode() === 419)
                || $response->getStatusCode() === 419;

            if ($isTokenMismatch) {
                $pesan = 'Sesi Anda telah berakhir. Silakan masuk kembali.';

                // Khusus request POST /logout dengan token kedaluwarsa: akhiri sesi lalu alihkan ke login
                if ($request->isMethod('post') && $request->is('logout')) {
                    Auth::logout();
                    if ($request->hasSession()) {
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                    }

                    return redirect()->route('login')->with('session_expired', $pesan);
                }

                if ($request->expectsJson()) {
                    return response()->json(['message' => $pesan], 419);
                }

                // Request biasa: gunakan tampilan modal "Sesi Telah Berakhir" bila tersedia
                if (view()->exists('auth.sesi-berakhir')) {
                    return redirect()->route('sesi.berakhir')->with('session_expired', $pesan);
                }

                return redirect()->route('login')->with('session_expired', $pesan);
            }

            return $response;
        });
    })->create();
