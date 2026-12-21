<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Пропускает дальше только пользователей с одной из переданных ролей
     * (значения App\Enums\UserRole: admin, redactor, author).
     * Использование: role:admin или role:author,redactor.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        if (! $user->hasRole(...$roles)) {
            abort(403, 'Доступ запрещён');
        }

        return $next($request);
    }
}
