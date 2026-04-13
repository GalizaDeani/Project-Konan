<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $messages = [
            'login.required'    => 'NIP atau Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ];

        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required'],
        ], $messages);

        $loginField = $request->input('login');
        $password = $request->input('password');
        $remember = $request->has('remember');

        if (Auth::attempt(['nip' => $loginField, 'password' => $password], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        if (Auth::attempt(['username' => $loginField, 'password' => $password], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'login' => 'NIP / Username atau Password salah.',
        ])->onlyInput('login');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}