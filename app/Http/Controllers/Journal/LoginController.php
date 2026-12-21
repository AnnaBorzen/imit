<?php

namespace App\Http\Controllers\Journal;

use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Http\Controllers\Controller;
//use Auth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    public function index()
    {
        return view('journal.login');
    }
    public function admincheck(Request $request)
    {
        $request->validate([
            'name' => ['required'],
            'password' => ['required'],
        ]);

        $user = User::where('name', $request->name)->first();

        if (!$user) {
            return back()->withInput()->withErrors(['name' => 'Пользователь не найден']);
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withInput()->withErrors(['password' => 'Неверный пароль']);
        }

        if ($user->role !== 'redactor' && $user->role !== 'author') {
            return back()->withInput()->withErrors(['name' => 'Недостаточно прав']);
        }

        Auth::login($user);
        return redirect('/journal')->with('success', 'Вы успешно вошли в систему');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        auth() -> logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}

