<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Pengguna;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login'); // arahkan ke file login.blade.php
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Cari pengguna berdasarkan username
        $pengguna = Pengguna::where('nama', $request->username)->first();

        // Jika username tidak ditemukan atau password tidak cocok
        if (!$pengguna || $pengguna->password !== $request->password) {
            return back()->with('error', 'Username atau Password Salah!');
        }

        // Simpan data pengguna di sesi jika login berhasil
        Session::put('pengguna', $pengguna);

        return redirect('/dashboard')->with('success', 'Login berhasil!');
    }

    public function logout()
    {
        Session::forget('pengguna');
        return redirect('/login')->with('success');
    }

}
