<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            if (in_array(Auth::user()->role, ['admin', 'technician'], true)) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginValue = trim($validated['login']);
        $loginField = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        if ($loginField === 'username') {
            $loginValue = strtolower($loginValue);
        }

        // Pastikan akun admin default tersedia jika database baru (mis. Supabase) belum di-seed
        if ($loginField === 'username' && $loginValue === 'admin' && !User::where('username', 'admin')->exists()) {
            User::updateOrCreate(
                ['email' => 'admin@fafakomputer.com'],
                [
                    'name' => 'Fafa Admin Master',
                    'username' => 'admin',
                    'phone_wa' => '081234567890',
                    'password' => Hash::make('password'),
                    'role' => 'admin',
                    'service_stamp_count' => 5,
                    'free_service_voucher' => 1,
                    'member_tier' => 'Workstation',
                ]
            );
        }

        if (Auth::attempt([$loginField => $loginValue, 'password' => $validated['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (in_array(Auth::user()->role, ['admin', 'technician'], true)) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->route('home');
        }

        return back()->withErrors([
            'login' => 'Email/username atau password tidak sesuai.',
        ])->onlyInput('login');
    }

    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            if (in_array(Auth::user()->role, ['admin', 'technician'], true)) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        return view('admin.auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone_wa' => ['required', 'string', 'max:20', 'unique:users,phone_wa'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'username.unique' => 'Username ini sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'phone_wa.unique' => 'Nomor WhatsApp ini sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => strtolower($validated['username']),
            'email' => $validated['email'],
            'phone_wa' => $validated['phone_wa'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'service_stamp_count' => 0,
            'free_service_voucher' => 0,
            'member_tier' => 'Basic Tier',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(Request $request): RedirectResponse
    {
        $wasAdmin = Auth::check() && in_array(Auth::user()->role, ['admin', 'technician'], true);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->routeIs('admin.logout') && $wasAdmin) {
            return redirect()->route('admin.login');
        }

        return redirect()->route('home');
    }
}
