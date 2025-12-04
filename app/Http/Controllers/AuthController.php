<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Tambahkan validasi form input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // =======================================================
            // REVISI LOGIKA REDIRECT ADMIN
            // Admin akan diarahkan ke halaman landing agar bisa melihat tampilan user
            // =======================================================
            if ($user->role === 'admin') {
                return redirect()->route('landing'); 
            }

            // Jika user biasa → masuk dashboard user
            return redirect()->route('user.dashboard');
        }

        // 2. Feedback lebih spesifik: Jika Auth::attempt gagal
        return back()
            ->withInput($request->except('password')) // Pertahankan input email
            ->withErrors(['login_gagal' => 'Login Gagal: Email atau Password yang Anda masukkan tidak valid.']);
    }


    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        // Langsung login setelah register
        Auth::attempt($request->only('email', 'password'));

        return redirect()->route('user.dashboard')->with('success', 'Akun berhasil dibuat dan Anda telah login!');
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('landing');
    }

}