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
    ->withMiddleware(function (Middleware $middleware): void {
        // Middleware RBAC: role:admin | role:petugas | role:pelapor | role:admin,petugas
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
        ]);

        // Tamu yang membuka halaman terproteksi diarahkan ke halaman login.
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Pengguna yang sudah login dan membuka /login diarahkan ke dashboard-nya.
        $middleware->redirectUsersTo(fn (Request $request) => route($request->user()->role->dashboardRoute()));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
