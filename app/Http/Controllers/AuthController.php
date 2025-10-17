<?php

namespace App\Http\Controllers;

use App\Models\Psikotes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function index()
    {
        return redirect()->route('login');
    }

    // Halaman register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function showLoginForm()
    {
        // Tampilkan view login dengan psikotes_id
        return view('auth.login');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'User',
            ]);

            return redirect()->route('login.form')->with('success', 'Registrasi berhasil! Silakan login.');
        } catch (\Exception $e) {
            return back()->with('error', 'Registrasi gagal. Silakan coba lagi.');
        }
    }

    public function login(Request $request)
    {
        try {
            // Validasi input
            $credentials = $request->validate([
                'username' => 'required|string',
                'password' => 'required|string',
            ]);

            if (Auth::attempt($credentials)) {
                // Regenerasi session untuk mencegah session hijacking
                $request->session()->regenerate();

                // Dapatkan user yang login
                $user = Auth::user();

                // Redirect berdasarkan role
                switch ($user->role) {
                    case 'Super Admin':
                        return redirect()->intended('/dashboard')->with('success', 'Login berhasil! Selamat datang Super Admin.');
                    case 'Admin':
                        return redirect()->intended('/dashboard')->with('success', 'Login berhasil! Selamat datang Admin.');
                    case 'Supervisor':
                        return redirect()->intended('/dashboard')->with('success', 'Login berhasil! Selamat datang Supervisor.');
                    case 'User':
                        return redirect()->intended('/user/dashboard')->with('success', 'Login berhasil! Selamat datang User.');
                    default:
                        return redirect()->intended('/dashboard')->with('success', 'Login berhasil!');
                }
            }

            // Jika autentikasi gagal
            return redirect()->back()->with('error', 'Username atau password salah.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.form');
    }
}
