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
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
{
    $credentials = $request->only('username', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();

        // ✅ SweetAlert success
        session()->flash('success', 'Login berhasil! Selamat datang ' . $user->name);

        // 🔥 redirect berdasarkan role
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.index');
        }

        if ($user->hasRole('karyawan')) {
            return redirect()->route('karyawan.index');
        }

        return redirect('/dashboard');
    }

    // ❌ LOGIN GAGAL
    return back()->withErrors([
        'username' => 'Username atau password salah',
    ])->with('error', 'Login gagal! Username atau password salah');
}

public function destroy(Request $request)
{
    auth()->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
}
}