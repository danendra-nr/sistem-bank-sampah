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
            return Auth::user()->role === 'admin' 
                ? redirect()->route('admin.dashboard') 
                : redirect()->route('warga.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentialsInput = $request->validate([
            'login_identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = $credentialsInput['login_identifier'];
        $password = $credentialsInput['password'];

        // Find user by NIK or Email/Username
        $user = User::where('nik', $identifier)
                    ->orWhere('email', $identifier)
                    ->first();

        if ($user && Auth::attempt(['id' => $user->id, 'password' => $password], $request->boolean('remember'))) {
            $request->session()->regenerate();

            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang kembali, Pengelola!');
            }

            return redirect()->intended(route('warga.dashboard'))
                ->with('success', 'Selamat datang di Bank Sampah, ' . $user->name . '!');
        }

        return back()->withErrors([
            'login_identifier' => 'NIK atau Password yang Anda masukkan tidak sesuai.',
        ])->onlyInput('login_identifier');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('landing')->with('success', 'Anda telah berhasil keluar.');
    }
}
