<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Audit\AuditLogger;
use App\Support\Security\BruteForceGuard;
use App\Support\Security\TwoFactor;
use Illuminate\Auth\Events\Failed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * [Indeks KAMI 6.15] Pendaftaran & verifikasi 2FA (TOTP) untuk akun panel admin.
 */
class TwoFactorController extends Controller
{
    public function __construct(private readonly TwoFactor $twoFactor) {}

    public function showSetup(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return $this->expired();
        }
        if ($user->hasTwoFactorEnabled()) {
            return redirect()->route('admin.two-factor.challenge');
        }

        $secret = $request->session()->get(TwoFactor::SESSION_SETUP_SECRET);
        if (! $secret) {
            $secret = $this->twoFactor->generateSecret();
            $request->session()->put(TwoFactor::SESSION_SETUP_SECRET, $secret);
        }

        return view('admin.auth.two-factor-setup', [
            'qrSvg' => $this->twoFactor->qrCodeSvg($this->twoFactor->otpauthUrl($user, $secret)),
            'secret' => $secret,
        ]);
    }

    public function confirmSetup(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);
        $secret = $request->session()->get(TwoFactor::SESSION_SETUP_SECRET);
        if (! $user || ! $secret || $user->hasTwoFactorEnabled()) {
            return $this->expired();
        }

        $request->validate(['code' => ['required', 'string', 'max:10']]);
        $this->guardAttempt($request, $user, fn () => $this->twoFactor->verify($user, $secret, $request->string('code')));

        $recoveryCodes = $this->twoFactor->generateRecoveryCodes();
        $user->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $recoveryCodes,
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->completeLogin($request, $user);
        AuditLogger::log('two_factor_enabled', "2FA diaktifkan untuk {$user->username}", $user, actor: $user);

        // Recovery code hanya ditampilkan satu kali.
        return redirect()->route('admin.two-factor.recovery-codes')
            ->with('two_factor_recovery_codes', $recoveryCodes);
    }

    public function showChallenge(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return $this->expired();
        }
        if (! $user->hasTwoFactorEnabled()) {
            return redirect()->route('admin.two-factor.setup');
        }

        return view('admin.auth.two-factor-challenge');
    }

    public function verifyChallenge(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);
        if (! $user || ! $user->hasTwoFactorEnabled()) {
            return $this->expired();
        }

        $request->validate([
            'code' => ['nullable', 'string', 'max:10'],
            'recovery_code' => ['nullable', 'string', 'max:32'],
        ]);

        $this->guardAttempt($request, $user, function () use ($request, $user) {
            if ($request->filled('recovery_code')) {
                return $this->twoFactor->useRecoveryCode($user, (string) $request->input('recovery_code'));
            }

            return $this->twoFactor->verify($user, (string) $user->two_factor_secret, (string) $request->input('code'));
        });

        $this->completeLogin($request, $user);

        return AuthController::redirectAfterLogin($user);
    }

    public function showRecoveryCodes(Request $request): View|RedirectResponse
    {
        $codes = $request->session()->get('two_factor_recovery_codes');
        if (! $codes) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.two-factor-recovery-codes', ['codes' => $codes]);
    }

    /**
     * Jalankan pengecekan kode dengan lockout 5x gagal (BruteForceGuard).
     */
    private function guardAttempt(Request $request, User $user, callable $check): void
    {
        $guard = new BruteForceGuard('two-factor', 'code');
        $identifier = (string) $user->getKey();
        $guard->ensureNotLocked($request, $identifier);

        if (! $check()) {
            event(new Failed('web', $user, ['two_factor' => true]));

            try {
                $guard->hit($request, $identifier);
            } catch (ValidationException $e) {
                // Terkunci: batalkan proses login yang menggantung.
                $this->forgetPending($request);
                throw $e;
            }

            throw ValidationException::withMessages(['code' => 'Kode verifikasi tidak valid.']);
        }

        $guard->clear($request, $identifier);
    }

    private function completeLogin(Request $request, User $user): void
    {
        $remember = (bool) $request->session()->get(TwoFactor::SESSION_PENDING_REMEMBER, false);
        $this->forgetPending($request);

        Auth::login($user, $remember);
        $request->session()->regenerate();
        $request->session()->put(TwoFactor::SESSION_PASSED, now()->timestamp);
    }

    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get(TwoFactor::SESSION_PENDING_USER);
        $at = (int) $request->session()->get(TwoFactor::SESSION_PENDING_AT, 0);

        if (! $id || now()->timestamp - $at > (int) config('security.two_factor.pending_ttl_seconds', 300)) {
            $this->forgetPending($request);

            return null;
        }

        $user = User::find($id);

        // Akun yang dinonaktifkan di tengah proses login tidak boleh menyelesaikan 2FA.
        if ($user?->isDeactivated()) {
            $this->forgetPending($request);

            return null;
        }

        return $user;
    }

    private function forgetPending(Request $request): void
    {
        $request->session()->forget([
            TwoFactor::SESSION_PENDING_USER,
            TwoFactor::SESSION_PENDING_REMEMBER,
            TwoFactor::SESSION_PENDING_AT,
            TwoFactor::SESSION_SETUP_SECRET,
        ]);
    }

    private function expired(): RedirectResponse
    {
        return redirect()->route('admin.login')
            ->withErrors(['login' => 'Sesi verifikasi 2FA berakhir. Silakan login kembali.']);
    }
}
