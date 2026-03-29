<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    // Tampilkan halaman login
    public function create(): View
    {
        return view('auth.login');
    }

    // Proses login
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Cek email & password
        $request->authenticate();

        // 2. Regenerasi session (keamanan)
        $request->session()->regenerate();

        // 3. Ambil data user yang baru login
        $user = Auth::user();

        // 4. Catat log aktivitas
        activity_log($user->id, 'Login ke sistem');

        // 5. Redirect sesuai role
        return match($user->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'petugas'  => redirect()->route('petugas.dashboard'),
            'peminjam' => redirect()->route('peminjam.dashboard'),
            default    => redirect('/'),
        };
    }

    // Proses logout
    public function destroy(Request $request): RedirectResponse
    {
        // Catat log sebelum logout
        if (Auth::check()) {
            activity_log(Auth::id(), 'Logout dari sistem');
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}