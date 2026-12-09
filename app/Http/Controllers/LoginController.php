<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    // Akun contoh. Belum memakai database.
    private array $akun = [
        'admin'  => ['password' => 'admin123',  'nama' => 'Administrator',  'role' => 'admin'],
        'kasir'  => ['password' => 'kasir123',  'nama' => 'Kasir',          'role' => 'kasir'],
        'gudang' => ['password' => 'gudang123', 'nama' => 'Petugas Gudang', 'role' => 'gudang'],
    ];

    public function index()
    {
        if (session('login')) {
            return redirect()->route('dashboard');
        }
        return view('layout.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = $this->akun[$request->username] ?? null;

        if ($user && $user['password'] === $request->password) {
            $request->session()->regenerate();
            session(['login' => true, 'nama' => $user['nama'], 'role' => $user['role']]);
            return redirect()->route('dashboard')->with('sukses', 'Selamat datang di Seafood MBG!');
        }

        return back()->with('gagal', 'Username atau password salah');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login');
    }
}
