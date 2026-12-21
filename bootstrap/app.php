<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
            'clear_cookies' => \App\Http\Middleware\ClearSessionCookies::class,
        ]);

        // гость с /admin попадает на вход в админку, гость с /journal — на вход в журнал
        $middleware->redirectGuestsTo(function (Request $request) {
            return $request->is('journal', 'journal/*', 'message/*', 'messages/*')
                ? route('login.journal')
                : route('login');
        });

        // уже вошедший пользователь не видит формы входа: admin → /admin, остальные → /journal
        $middleware->redirectUsersTo(function (Request $request) {
            return $request->user()?->hasRole('admin') ? '/admin' : '/journal';
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
