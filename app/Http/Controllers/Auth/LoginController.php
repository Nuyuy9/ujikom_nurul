<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // TAMPILKAN FORM LOGIN
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        // validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // ambil data login
        $credentials = $request->only('email', 'password');

        // coba login
        if (Auth::attempt($credentials)) {

            // regenerasi session (penting biar aman)
            $request->session()->regenerate();

            // ambil user login
            $user = Auth::user();

            // redirect berdasarkan role
            if ($user->hasRole('admin')) {
                return redirect('/admin');
            }

            return redirect('/karyawan');
        }

        // kalau gagal login
        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // hapus session total
        $request->session()->invalidate();

        // regenerasi token biar tidak bisa reuse
        $request->session()->regenerateToken();

        // clear semua data session
        $request->session()->flush();

        return redirect('/login');
    }
}