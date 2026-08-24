<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Menampilkan halaman form login
    public function showLoginForm()
    {
        // Jika user sudah login, jangan izinkan buka halaman login lagi
        if (Auth::check()) {
            // Arahkan ke dashboard masing-masing sesuai role
            if (Auth::user()->role === \App\Enums\UserRole::SUPER_ADMIN) {
                return redirect()->intended('admin/dashboard');
            } elseif (Auth::user()->role === \App\Enums\UserRole::KEPSEK) {
                return redirect()->intended('kepsek/dashboard');
            }

            // Default arahkan ke guru
            return redirect()->intended('guru/dashboard');
        }

        return view('auth.login');
    }

    // 2. Memproses data dari form login
    public function login(Request $request)
    {
        // Validasi input: Pastikan email dan password tidak kosong
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Auth::attempt akan mengecek ke database apakah email & password cocok
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            \App\Models\ActivityLog::record('LOGIN', 'User berhasil login ke sistem', $user->id);

            // Cek apakah akun sudah aktif/diverifikasi oleh admin
            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Akun Anda belum aktif. Silakan tunggu verifikasi admin.',
                ])->onlyInput('email');
            }

            // Mencegah serangan Session Fixation
            $request->session()->regenerate();

            // Cek role user, lempar ke dashboard masing-masing
            if (Auth::user()->role === \App\Enums\UserRole::SUPER_ADMIN) {
                return redirect()->intended('admin/dashboard');
            } elseif (Auth::user()->role === \App\Enums\UserRole::KEPSEK) {
                return redirect()->intended('kepsek/dashboard');
            }

            // Default arahkan ke guru
            return redirect()->intended('guru/dashboard');
        }

        // Jika salah, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email'); // Tetap pertahankan ketikan email agar user tidak perlu mengetik ulang
    }

    // 3. Memproses Logout
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus semua data sesi (Standar Keamanan Profesional)
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Arahkan kembali ke halaman login
        return redirect('/login');
    }
}