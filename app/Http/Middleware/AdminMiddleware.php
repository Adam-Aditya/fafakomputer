<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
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

        if (!in_array(auth()->user()->role, ['admin', 'technician'], true)) {
            abort(403, 'Akses ditolak. Halaman ini khusus Administrator & Teknisi fafakomputer.');
        }

        return $next($request);
    }
}
