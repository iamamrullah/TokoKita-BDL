<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    // Memproses login admin
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:120'],
            'password' => ['required', 'string'],
        ]);

        $admin = DB::table('admin_users')
            ->where('email', $credentials['email'])
            ->first();

        // Memeriksa email dan password
        if (
            !$admin ||
            !Hash::check(
                $credentials['password'],
                $admin->password_hash
            )
        ) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        // Membuat session baru setelah login berhasil
        $request->session()->regenerate();

        $request->session()->put([
            'admin_id' => $admin->id_admin,
            'admin_name' => $admin->nama,
            'admin_email' => $admin->email,
        ]);

        return redirect()
            ->intended(route('admin.dashboard'))
            ->with('success', 'Login berhasil. Selamat datang, ' . $admin->nama . '!');
    }

    // Logout admin
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Anda berhasil logout.');
    }
}
