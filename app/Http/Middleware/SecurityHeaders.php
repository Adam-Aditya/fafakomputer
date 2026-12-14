<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * [Indeks KAMI 6.19] HTTP security headers untuk seluruh respons web.
 *
 * CSP memakai nonce per-request untuk <script>; tidak ada 'unsafe-inline'
 * maupun 'unsafe-eval' pada script-src. Atribut style inline masih
 * diizinkan (risiko rendah: tidak bisa mengeksekusi kode).
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        // Nonce harus dibuat sebelum view dirender (dipakai @vite & <script nonce>).
        $nonce = Vite::useCspNonce();

        /** @var Response $response */
        $response = $next($request);

        if (function_exists('header_remove')) {
            header_remove('X-Powered-By');
        }
        $response->headers->remove('X-Powered-By');

        $cspHeader = config('security.headers.csp_report_only')
            ? 'Content-Security-Policy-Report-Only'
            : 'Content-Security-Policy';

        $headers = [
            $cspHeader => $this->contentSecurityPolicy($nonce),
            'X-Frame-Options' => 'DENY',
            'X-Content-Type-Options' => 'nosniff',
            // URL tracking memuat kode tiket & no. WA di query string:
            // jangan kirim Referer ke situs lain sama sekali.
            'Referrer-Policy' => 'same-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(self), payment=(), usb=(), browsing-topics=()',
            'Cross-Origin-Opener-Policy' => 'same-origin',
        ];

        if ($request->isSecure() || app()->environment('production')) {
            $headers['Strict-Transport-Security'] = 'max-age='.(int) config('security.headers.hsts_max_age').'; includeSubDomains';
        }

        foreach ($headers as $name => $value) {
            $response->headers->set($name, $value);
        }

        return $response;
    }

    private function contentSecurityPolicy(string $nonce): string
    {
        $scriptSrc = ["'self'", "'nonce-{$nonce}'"];
        $styleSrc = ["'self'", "'unsafe-inline'", 'https://fonts.googleapis.com'];
        $connectSrc = ["'self'", 'https://nominatim.openstreetmap.org'];

        // Server dev Vite (npm run dev) hanya di lokal.
        if (Vite::isRunningHot()) {
            $hot = rtrim((string) @file_get_contents(Vite::hotFile()));
            $ws = preg_replace('#^http#', 'ws', $hot);
            array_push($scriptSrc, $hot);
            array_push($styleSrc, $hot);
            array_push($connectSrc, $hot, $ws);
        }

        $directives = [
            'default-src' => ["'self'"],
            'script-src' => $scriptSrc,
            'style-src' => $styleSrc,
            'font-src' => ["'self'", 'https://fonts.gstatic.com', 'data:'],
            'img-src' => ["'self'", 'data:', 'blob:'],
            'connect-src' => $connectSrc,
            'object-src' => ["'none'"],
            'base-uri' => ["'self'"],
            // Order katalog me-redirect ke WhatsApp setelah POST.
            'form-action' => ["'self'", 'https://wa.me', 'https://api.whatsapp.com'],
            'frame-ancestors' => ["'none'"],
        ];

        $policy = collect($directives)
            ->map(fn (array $sources, string $directive) => $directive.' '.implode(' ', $sources))
            ->implode('; ');

        if (app()->environment('production')) {
            $policy .= '; upgrade-insecure-requests';
        }

        return $policy;
    }
}
