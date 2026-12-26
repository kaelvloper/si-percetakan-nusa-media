<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Menampilkan formulir login member.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses autentikasi login pengguna.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Silakan masukkan alamat email Anda.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Silakan masukkan kata sandi Anda.',
        ]);

        $remember = $request->boolean('remember');

        // Antisipasi jika ada akun di database yang masih menyimpan password plain-text
        $user = User::where('email', $credentials['email'])->first();
        if ($user && !Hash::isHashed($user->password)) {
            if ($user->password === $credentials['password']) {
                $user->password = Hash::make($credentials['password']);
                $user->save();
            } else {
                throw ValidationException::withMessages([
                    'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai dengan catatan kami.',
                ]);
            }
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Smart Redirect Berdasarkan Role
            $role = Auth::user()->role;
            if ($role === 'admin' || $role === 'pemilik') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('member.dashboard');
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai dengan catatan kami.',
        ]);
    }

    /**
     * Menampilkan formulir pendaftaran member baru.
     */
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    /**
     * Memproses pendaftaran akun member baru.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_wa'    => ['required', 'string', 'max:25'],
            'alamat'   => ['nullable', 'string', 'max:1000'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format alamat email tidak valid.',
            'email.unique'       => 'Alamat email ini sudah terdaftar. Silakan gunakan email lain atau masuk.',
            'no_wa.required'     => 'Nomor WhatsApp wajib diisi untuk konfirmasi pesanan.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'no_wa'    => trim($validated['no_wa']),
            'alamat'   => $validated['alamat'] ? trim($validated['alamat']) : null,
            'role'     => 'pelanggan',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('member.dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang di Portal Pelanggan Media Perkasa.');
    }

    /**
     * Mengeluarkan pengguna dari sistem (logout).
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Anda telah berhasil keluar dari akun.');
    }
}
