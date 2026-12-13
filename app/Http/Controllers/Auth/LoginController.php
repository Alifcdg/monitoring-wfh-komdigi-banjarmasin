<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Hanya akun dengan status Aktif yang boleh login
        $credentials['status_akun'] = 'Aktif';

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            $namaRole = $user->role?->nama_role;

            if ($namaRole === 'Admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($namaRole === 'Pegawai') {
                return redirect()->route('pegawai.dashboard');
            }

            if ($namaRole === 'Kepala Balai') {
                return redirect()->route('kepala-balai.dashboard');
            }

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'username' => 'Role akun tidak dikenali.',
            ]);
        }

        return back()->withErrors([
            'username' => 'Username, password, atau status akun tidak valid.',
        ])->onlyInput('username');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
