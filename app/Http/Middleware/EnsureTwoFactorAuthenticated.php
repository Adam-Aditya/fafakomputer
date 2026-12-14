<?php

namespace App\Http\Middleware;

use App\Support\Security\TwoFactor;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * [Indeks KAMI 6.15] Akun yang wajib 2FA hanya boleh mengakses panel admin
 * jika sesi ini sudah lulus verifikasi TOTP. Sesi yang login tanpa melewati
 * 2FA (mis. lewat cookie "Ingat saya") dipaksa logout & login ulang.
 */
class EnsureTwoFactorAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->requiresTwoFactor() && ! $request->session()->has(TwoFactor::SESSION_PASSED)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->withErrors(['login' => 'Sesi admin memerlukan verifikasi 2FA. Silakan login kembali.']);
        }

        return $next($request);
    }
}
