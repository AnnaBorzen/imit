<?php

namespace App\Http\Controllers\Journal;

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
     * Форма входа в кабинет журнала.
     */
    public function index(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect($this->homeFor(Auth::user()));
        }

        return view('journal.login');
    }

    /**
     * Вход в журнал: только пользователи с ролью author или redactor.
     * Администратор в журнал не входит — он работает в /admin.
     */
    public function admincheck(LoginRequest $request): RedirectResponse
    {
        return $this->attemptRoleLogin($request, [UserRole::Author, UserRole::Redactor], '/journal');
    }
}
