<?php

namespace App\Support\Security;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * [Indeks KAMI 6.16] Pembatasan percobaan gagal + lockout.
 *
 * Setiap kegagalan (login salah / tiket tidak ditemukan) menambah hitungan
 * untuk kunci tertentu. Setelah `max_attempts` kali gagal, kunci tersebut
 * dikunci selama `decay_seconds`. Hitungan disimpan di cache store
 * `cache.limiter` (database) agar tetap berlaku di lingkungan serverless.
 */
class BruteForceGuard
{
    public function __construct(
        private readonly string $scope,
        private readonly string $field,
    ) {}

    public static function forLogin(): self
    {
        return new self('login', 'login');
    }

    public static function forTracking(): self
    {
        return new self('tracking', 'ticket_code');
    }

    public function key(Request $request, string $identifier = ''): string
    {
        return $this->scope.':'.Str::transliterate(Str::lower(trim($identifier))).'|'.$request->ip();
    }

    /**
     * Lempar ValidationException jika kunci sedang dalam masa lockout.
     */
    public function ensureNotLocked(Request $request, string $identifier = ''): void
    {
        $key = $this->key($request, $identifier);

        if (! RateLimiter::tooManyAttempts($key, $this->maxAttempts())) {
            return;
        }

        $this->throwLocked($key);
    }

    /**
     * Catat satu kegagalan; jika batas tercapai, picu event Lockout & tolak.
     */
    public function hit(Request $request, string $identifier = ''): void
    {
        $key = $this->key($request, $identifier);
        RateLimiter::hit($key, $this->decaySeconds());

        if (RateLimiter::tooManyAttempts($key, $this->maxAttempts())) {
            event(new Lockout($request));
            $this->throwLocked($key);
        }
    }

    /**
     * Versi tanpa exception (untuk halaman GET): kembalikan pesan lockout atau null.
     */
    public function lockoutMessage(Request $request, string $identifier = ''): ?string
    {
        $key = $this->key($request, $identifier);

        if (! RateLimiter::tooManyAttempts($key, $this->maxAttempts())) {
            return null;
        }

        return $this->message($key);
    }

    /**
     * Versi tanpa exception dari hit(): kembalikan pesan bila baru saja terkunci.
     */
    public function hitQuietly(Request $request, string $identifier = ''): ?string
    {
        $key = $this->key($request, $identifier);
        RateLimiter::hit($key, $this->decaySeconds());

        if (RateLimiter::tooManyAttempts($key, $this->maxAttempts())) {
            event(new Lockout($request));

            return $this->message($key);
        }

        return null;
    }

    public function clear(Request $request, string $identifier = ''): void
    {
        RateLimiter::clear($this->key($request, $identifier));
    }

    private function throwLocked(string $key): never
    {
        throw ValidationException::withMessages([
            $this->field => $this->message($key),
        ])->status(429);
    }

    private function message(string $key): string
    {
        $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));

        return "Terlalu banyak percobaan gagal. Demi keamanan, coba lagi dalam {$minutes} menit.";
    }

    private function maxAttempts(): int
    {
        return (int) config('security.lockout.max_attempts', 5);
    }

    private function decaySeconds(): int
    {
        return (int) config('security.lockout.decay_seconds', 900);
    }
}
