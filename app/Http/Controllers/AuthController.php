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

            if ($user->status !== 'aktif') {
                $this->forceLogout($request);

                return back()->withErrors([
                    'email' => 'Akun kamu sedang tidak aktif.',
                ])->onlyInput('email');
            }

            // Cek kesesuaian jika user memilih tab khusus ('admin' atau 'kasir')
            $selectedRole = $request->input('login_as');
            if (in_array($selectedRole, ['admin', 'kasir'], true) && $user->role !== $selectedRole) {
                $this->forceLogout($request);

                return back()->withErrors([
                    'email' => "Akun ini bukan akun {$selectedRole}. Silakan pilih tab login yang sesuai.",
                ])->onlyInput('email');
            }

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'kasir') {
                return redirect()->route('kasir.dashboard');
            }

            $this->forceLogout($request);

            return back()->withErrors([
                'email' => 'Role akun tidak dikenali.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $this->forceLogout($request);

        return redirect()->route('login');
    }

    private function forceLogout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}