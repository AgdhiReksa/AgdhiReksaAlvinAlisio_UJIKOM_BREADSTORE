<?php
// app/Http/Controllers/LoginController.php

namespace App\Http\Controllers;

use App\Models\Kasir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('home.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'NamaKasir' => 'required',
            'password' => 'required',
        ]);

        // Contoh autentikasi sederhana (ganti dengan logika sesuai kebutuhan, misal menggunakan Auth::attempt)
        $credentials = $request->only('NamaKasir', 'password');

        if (Auth::attempt($credentials)) {
            // Login berhasil, redirect ke dashboard atau halaman lain
            return redirect()->intended('home.dashboard');
        }

        // Jika gagal, kembali ke form dengan error
        return back()->withErrors([
            'NamaKasir' => 'Tidak ada NamaKasir yang sesuai Di data Kasir!!',
            'Password' => 'Tidak ada Password yang sesuai Di data Kasir!!',
        ]);
    }
}
