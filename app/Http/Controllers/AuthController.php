<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Jika sudah login, langsung lempar ke riwayat admin
        if (session()->has('is_admin')) {
            return redirect()->route('admin.history');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Ganti 'adminmaos' dan 'pertamina123' sesuai kredensial yang kamu inginkan
        if ($request->username === 'adminmaos' && $request->password === 'pertamina123') {
            $request->session()->put('is_admin', true);
            return redirect()->route('admin.history')->with('success', 'Selamat datang Admin!');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');
        return redirect()->route('history')->with('success', 'Berhasil keluar dari mode Admin.');
    }
}