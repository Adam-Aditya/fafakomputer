<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Security\BruteForceGuard;
use App\Support\Security\PasswordPolicy;
use App\Support\Security\TwoFactor;
use Illuminate\Auth\Events\Failed;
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

        // [Indeks KAMI 6.16] Tolak lebih awal bila akun+IP ini sedang terkunci.
        $guard = BruteForceGuard::forLogin();
        $guard->ensureNotLocked($request, $loginValue);

        $credentials = [$loginField => $loginValue, 'password' => $validated['password']];

        if (Auth::validate($credentials)) {
            /** @var User $user */
            $user = Auth::getLastAttempted();
            $guard->clear($request, $loginValue);

            // [Indeks KAMI 5.16] Akun staf yang dinonaktifkan tidak boleh login.
            if ($user->isDeactivated()) {
                event(new Failed('web', $user, ['login' => $loginValue, 'deactivated' => true]));

                return back()->withErrors([
                    'login' => 'Akun ini sudah dinonaktifkan. Hubungi admin fafakomputer.',
                ])->onlyInput('login');
            }

            // [Indeks KAMI 6.15] Akun panel admin wajib lulus 2FA sebelum benar-benar login.
            if ($user->requiresTwoFactor()) {
                $request->session()->regenerate();
                $request->session()->put([
                    TwoFactor::SESSION_PENDING_USER => $user->getKey(),
                    TwoFactor::SESSION_PENDING_REMEMBER => $request->boolean('remember'),
                    TwoFactor::SESSION_PENDING_AT => now()->timestamp,
                ]);

                return redirect()->route(
                    $user->hasTwoFactorEnabled() ? 'admin.two-factor.challenge' : 'admin.two-factor.setup'
                );
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return $this->redirectAfterLogin($user);
        }

        event(new Failed('web', Auth::getLastAttempted(), $credentials));

        // Catat kegagalan; percobaan ke-5 memicu lockout + event Lockout.
        $guard->hit($request, $loginValue);

        return back()->withErrors([
            'login' => 'Email/username atau password tidak sesuai.',
        ])->onlyInput('login');
    }

    public static function redirectAfterLogin(User $user): RedirectResponse
    {
        if ($user->isStaff()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->route('home');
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
            'phone_wa' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-]{6,22}$/', 'unique:users,phone_wa'],
            'password' => PasswordPolicy::rules(),
            'privacy_consent' => ['accepted'], // [5.14 / 7.10] persetujuan PDP wajib
        ], [
            'privacy_consent.accepted' => 'Anda perlu menyetujui Kebijakan Privasi untuk melanjutkan.',
            'username.unique' => 'Username ini sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'phone_wa.unique' => 'Nomor WhatsApp ini sudah terdaftar.',
            'phone_wa.regex' => 'Nomor WhatsApp hanya boleh berisi angka (boleh diawali +).',
            ...PasswordPolicy::messages(),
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
        $user->forceFill([
            'privacy_consent_at' => now(),
            'privacy_policy_version' => config('security.privacy.policy_version'),
        ])->save();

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
