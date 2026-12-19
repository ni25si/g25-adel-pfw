<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // --- LOGIN ---
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Data tambahan ini terpisah dari status autentikasi
            session(['last_login' => now()]);

            // Redirect sesuai role
            if (Auth::user()->role === 'Admin') {
                return redirect()->intended(route('dashboard'))
                    ->with('success', 'Login berhasil sebagai Admin!');
            }

            return redirect()->intended(route('home'))
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->onlyInput('email');
    }

    // --- LOGIN GOOGLE (SOCIALITE) ---
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $email_user = $googleUser->email;

            // Cek apakah email Google sudah terdaftar di database
            $user = User::where('email', $email_user)->first();

            if (!$user) {
                // Jika belum ada, otomatis buat akun baru dengan role Pelanggan
                $user = User::create([
                    'name'     => $googleUser->name,
                    'email'    => $email_user,
                    'password' => Hash::make(Str::random(16)),
                    'role'     => 'Pelanggan',
                ]);

                // Kirim notifikasi ke user baru
                $user->notify(new WelcomeUser());
            }

            Auth::login($user);
            $request->session()->regenerate();
            session(['last_login' => now()]);

            // Redirect sesuai role (sama seperti login biasa)
            if ($user->role === 'Admin') {
                return redirect()->intended(route('dashboard'))
                    ->with('success', 'Login Google berhasil sebagai Admin!');
            }

            return redirect()->intended(route('home'))
                ->with('success', 'Login Google berhasil!');
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Gagal login menggunakan Google. Silakan coba lagi.']);
        }
    }

    // --- LOGOUT ---
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.index')
            ->with('success', 'Anda telah berhasil logout.');
    }

    // --- REGISTER (Otomatis Role Pelanggan) ---
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'Pelanggan', // Otomatis Pelanggan, Admin hanya via Seeder
        ]);

        // Kirim notifikasi ke user baru
        $user->notify(new WelcomeUser());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Registrasi berhasil! Selamat datang.');
    }

    // --- LUPA PASSWORD (Reset Password Baru) ---
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.exists' => 'Email tidak terdaftar di sistem.',
        ]);

        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('auth.index')
            ->with('success', 'Password berhasil diperbarui! Silakan login dengan password baru.');
    }
}