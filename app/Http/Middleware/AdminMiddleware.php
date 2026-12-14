<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Pastikan pengguna sudah login dan memiliki role admin atau technician.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('admin.login');
        }

        // [Indeks KAMI 5.16] Sesi milik akun yang baru dinonaktifkan langsung diputus.
        if (auth()->user()->isDeactivated()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->withErrors(['login' => 'Akun ini sudah dinonaktifkan. Hubungi admin fafakomputer.']);
        }

        // Hak akses per fitur (admin vs technician) diatur lewat Gate di AppServiceProvider.
        if (! auth()->user()->isStaff()) {
            abort(403, 'Akses ditolak. Halaman ini khusus Administrator & Teknisi fafakomputer.');
        }

        return $next($request);
    }
}
