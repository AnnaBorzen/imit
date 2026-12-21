<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Concerns\AuthenticatesByRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    use AuthenticatesByRole;

    /**
     * Форма входа в админ-панель.
     */
    public function index(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect($this->homeFor(Auth::user()));
        }

        return view('auth.admin.login');
    }

    /**
     * Вход в админ-панель: только пользователи с ролью admin.
     */
    public function admincheck(LoginRequest $request): RedirectResponse
    {
        return $this->attemptRoleLogin($request, [UserRole::Admin], '/admin');
    }
}
