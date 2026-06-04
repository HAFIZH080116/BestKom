<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman Login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUserByRole(Auth::user());
        }
        return view('auth.login');
    }

    /**
     * Proses Login.
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cari user berdasarkan username
        $user = User::where('username', $request->username)->first();

        // Verifikasi keberadaan user dan password hash
        if ($user && Hash::check($request->password, $user->password)) {
            // Login user secara manual ke dalam Guard Session Laravel
            Auth::login($user);

            // Session Regeneration untuk keamanan (menghindari Session Fixation)
            $request->session()->regenerate();

            // Redirect sesuai role
            return $this->redirectUserByRole($user);
        }

        // Jika login gagal, kembalikan dengan pesan error
        return back()->withErrors([
            'loginError' => 'Username atau password salah.',
        ])->withInput($request->only('username'));
    }

    /**
     * Tampilkan halaman Register.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectUserByRole(Auth::user());
        }
        return view('auth.register');
    }

    /**
     * Proses Register Pelanggan Baru.
     */
    public function register(Request $request)
    {
        // Validasi data input pendaftaran
        $request->validate([
            'nama' => 'required|string|max:100',
            'no' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:user,email',
            'username' => 'required|string|max:50|unique:user,username',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'no.required' => 'Nomor HP/Telepon wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Buat user baru dengan role 'user' (pelanggan)
        User::create([
            'nama' => $request->nama,
            'no' => $request->no,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        // Redirect ke login dengan flash alert sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login untuk memulai.');
    }

    /**
     * Proses Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate session & regenerate token untuk proteksi CSRF berikutnya
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Helper untuk redirect berdasarkan role user.
     */
    private function redirectUserByRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->intended('/admin');
        }
        return redirect()->intended('/user');
    }
}
