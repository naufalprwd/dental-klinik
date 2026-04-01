<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);
    
    $loginField = filter_var($request->username, FILTER_VALIDATE_EMAIL) 
        ? 'email' 
        : 'username';
    
    $credentials = [
        $loginField => $request->username,
        'password' => $request->password
    ];

    // Tambahkan debug: cek apakah user dengan username/email tersebut ada
    $user = User::where($loginField, $request->username)->first();
    
    if (!$user) {
        return back()->withErrors([
            'username' => 'User dengan '.$loginField.' ini tidak ditemukan.',
        ])->withInput();
    }

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    // Log untuk debugging
    \Log::info('Login gagal. Credentials:', [
        'field' => $loginField,
        'value' => $request->username,
        'password_provided' => $request->password ? 'Yes (not shown)' : 'No',
        'user_exists' => $user ? 'Yes' : 'No'
    ]);

    return back()->withErrors([
        'username' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
    ])->withInput();
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}