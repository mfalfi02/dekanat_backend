<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\DosenDekanat;
use App\Models\Mahasiswa;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,dosen_dekanat,mahasiswa',
        ]);

        $credentials = $request->only('email', 'password');
        $role = $request->input('role');

        $guard = match ($role) {
            'admin' => 'admin',
            'dosen_dekanat' => 'dosen',
            'mahasiswa' => 'mahasiswa',
            default => null,
        };

        if (Auth::guard($guard)->attempt($credentials)) {
            $request->session()->regenerate();

            if ($role === 'admin') {
                return redirect()->route('dashboard.admin');
            } elseif ($role === 'dosen_dekanat') {
                return redirect()->route('dashboard.dosen');
            } elseif ($role === 'mahasiswa') {
                return redirect()->route('dashboard.mahasiswa');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
