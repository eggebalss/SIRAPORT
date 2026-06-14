<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // 2. Coba autentikasi
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 3. Cek role dan redirect ke ruangan yang tepat
            $role = Auth::user()->role;
            if ($role === 'kurikulum') {
                return redirect()->route('kurikulum.dashboard');
            } elseif ($role === 'guru') {
                return redirect()->route('guru.dashboard');
            }
        }

        // 4. Jika gagal, kembalikan ke form dengan pesan error
        return back()->withErrors([
            'username' => 'Username atau password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    /**
     * DOKUMENTASI: Memproses penghapusan sesi pengguna dan mengarahkannya kembali ke pintu masuk login.
     */
    public function logout(\Illuminate\Http\Request $request)
    {
        // 1. Hapus data autentikasi pengguna dari sistem Guard Laravel
        Auth::logout();

        // 2. Hancurkan seluruh data sesi (session) yang tersimpan di server untuk akun ini
        $request->session()->invalidate();

        // 3. Buat ulang token CSRF baru demi keamanan agar token lama tidak bisa dibajak
        $request->session()->regenerateToken();

        // 4. Lemparkan kembali pengguna ke halaman form login utama
        return redirect()->route('login');
    }
}