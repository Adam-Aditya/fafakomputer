<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * [Indeks KAMI 6.15] Pengguna dengan password sementara (hasil reset admin)
 * hanya boleh membuka halaman ganti password atau logout.
 */
class EnsurePasswordIsChanged
{
    private const ALLOWED_ROUTES = [
        'account.password.edit',
        'account.password.update',
        'logout',
        'admin.logout',
        // Staf baru perlu melihat recovery code 2FA tepat setelah setup, sebelum ganti password.
        'admin.two-factor.recovery-codes',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password && ! $request->routeIs(...self::ALLOWED_ROUTES)) {
            if ($request->expectsJson()) {
                abort(403, 'Anda wajib mengganti password sementara terlebih dahulu.');
            }

            return redirect()->route('account.password.edit');
        }

        return $next($request);
    }
}
