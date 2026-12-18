<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('dashboard.admin')
                    ->with('success', 'Login berhasil. Selamat datang, Admin!');
            }

            if ($user->role === 'dosen') {
                return redirect()->route('dashboard.dosen')
                    ->with('success', 'Login berhasil. Selamat datang, Dosen!');
            }

            if ($user->role === 'mahasiswa') {
                return redirect()->route('dashboard.mahasiswa')
                    ->with('success', 'Login berhasil. Selamat datang, Mahasiswa!');
            }

            Auth::logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Role akun tidak dikenali.']);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout.');
    }
}
