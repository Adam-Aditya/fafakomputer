<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * [Indeks KAMI 6.17] Logout otomatis panel admin setelah idle N menit
 * (default 30, config security.admin_idle_timeout_minutes).
 */
class AdminIdleTimeout
{
    public const SESSION_KEY = 'admin.last_activity_at';

    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session();
        $now = now()->timestamp;
        $last = (int) $session->get(self::SESSION_KEY, $now);
        $limit = (int) config('security.admin_idle_timeout_minutes', 30) * 60;

        if ($now - $last > $limit) {
            // Event Logout tetap terpicu sehingga tercatat di audit log.
            Auth::guard('web')->logout();
            $session->invalidate();
            $session->regenerateToken();

            return redirect()->route('admin.login')
                ->withErrors(['login' => 'Sesi admin berakhir karena tidak ada aktivitas selama '.($limit / 60).' menit. Silakan login kembali.']);
        }

        $session->put(self::SESSION_KEY, $now);

        return $next($request);
    }
}
