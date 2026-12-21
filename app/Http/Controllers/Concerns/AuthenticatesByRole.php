<?php

namespace App\Http\Controllers\Concerns;

use App\Enums\UserRole;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

trait AuthenticatesByRole
{
    /**
     * Единая проверка входа: логин + пароль + роль.
     *
     * Сообщение об ошибке одинаковое для несуществующего логина, неверного пароля
     * и неподходящей роли, чтобы не раскрывать, какие пользователи есть в системе.
     * Количество попыток ограничено: 5 в минуту на пару «логин|IP».
     *
     * @param  array<int, UserRole>  $roles
     */
    protected function attemptRoleLogin(LoginRequest $request, array $roles, string $redirectTo): RedirectResponse
    {
        // типы полей уже проверены в LoginRequest; здесь — логин, пароль, роль и лимит попыток
        $throttleKey = 'login:'.mb_strtolower((string) $request->input('name')).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withInput($request->only('name'))
                ->withErrors(['name' => "Слишком много попыток входа. Повторите через {$seconds} сек."]);
        }

        $user = User::where('name', $request->input('name'))->first();

        if (! $user
            || ! Hash::check((string) $request->input('password'), $user->password)
            || ! $user->hasRole(...$roles)) {
            RateLimiter::hit($throttleKey, 60);

            return back()->withInput($request->only('name'))
                ->withErrors(['name' => 'Неверный логин или пароль']);
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($redirectTo)->with('success', 'Вы успешно вошли в систему');
    }

    /**
     * Куда отправить уже авторизованного пользователя (для страниц входа).
     */
    protected function homeFor(?User $user): string
    {
        return $user?->isAdmin() ? '/admin' : '/journal';
    }
}
