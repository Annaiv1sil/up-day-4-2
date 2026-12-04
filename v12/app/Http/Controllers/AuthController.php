<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'min:6', 'regex:/^[a-zA-Z0-9]+$/', 'unique:users,login'],
            'password' => ['required', 'string', 'min:8'],
            'fio' => ['required', 'string', 'regex:/^[а-яА-ЯёЁ\s\-]+$/u'],
            'phone' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email'],
        ], [
            'login.regex' => 'Логин должен содержать только латинские буквы и цифры.',
            'login.min' => 'Логин должен быть не менее 6 символов.',
            'login.unique' => 'Такой логин уже занят.',
            'password.min' => 'Пароль должен быть не менее 8 символов.',
            'fio.regex' => 'ФИО должно содержать только кириллицу и пробелы.',
            'email.unique' => 'Такой e-mail уже зарегистрирован.',
        ]);

        $user = User::create($data);
        Auth::login($user);

        return redirect()->route('cabinet');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if ($request->login === 'Admin26' && $request->password === 'Demo20.') {
            session(['is_admin' => true]);
            return redirect()->route('admin.index');
        }

        if (Auth::attempt(['login' => $request->login, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('cabinet');
        }

        return back()->withErrors([
            'login' => 'Неверный логин или пароль.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        session()->forget('is_admin');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}