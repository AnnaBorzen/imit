<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Concerns\AuthenticatesByRole;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
    public function admincheck(Request $request): RedirectResponse
    {
        return $this->attemptRoleLogin($request, [UserRole::Admin], '/admin');
    }
}
