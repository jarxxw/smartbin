<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Pengguna;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // 🔥 Gunakan BINARY agar pencarian case-sensitive
        $pengguna = Pengguna::whereRaw('BINARY nama = ?', [$request->username])->first();

        // Jika username tidak ditemukan
        if (!$pengguna) {
            return back()->with('error', 'Username tidak ditemukan!');
        }

        // Cek password (belum hashing)
        if ($pengguna->password !== $request->password) {
            return back()->with('error', 'Password salah!');
        }

        // Simpan ke session
        Session::put('pengguna', $pengguna);

        return redirect('/dashboard')->with('success', 'Login berhasil!');
    }

    public function logout()
    {
        Session::forget('pengguna');
        return redirect('/login')->with('success', 'Logout berhasil!');
    }
}
