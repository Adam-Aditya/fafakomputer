<?php

namespace App\Support\Security;

use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

/**
 * [Indeks KAMI 6.15] Helper 2FA berbasis TOTP (RFC 6238, kompatibel dengan
 * Google Authenticator, Microsoft Authenticator, Authy, 2FAS, dll).
 */
class TwoFactor
{
    public const SESSION_PENDING_USER = 'two_factor.pending_user_id';

    public const SESSION_PENDING_REMEMBER = 'two_factor.pending_remember';

    public const SESSION_PENDING_AT = 'two_factor.pending_at';

    public const SESSION_SETUP_SECRET = 'two_factor.setup_secret';

    public const SESSION_PASSED = 'two_factor.passed_at';

    public function __construct(private readonly Google2FA $engine = new Google2FA) {}

    public function generateSecret(): string
    {
        return $this->engine->generateSecretKey(32);
    }

    public function otpauthUrl(User $user, string $secret): string
    {
        return $this->engine->getQRCodeUrl(
            (string) config('security.two_factor.issuer'),
            $user->email ?: (string) $user->username,
            $secret
        );
    }

    /**
     * SVG QR code. Isinya hanya pola modul QR yang dibangkitkan dari URL
     * otpauth milik server sendiri, bukan input pengguna, sehingga aman
     * dirender tanpa escape.
     */
    public function qrCodeSvg(string $url): string
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle(200, 1), new SvgImageBackEnd));

        return $writer->writeString($url);
    }

    /**
     * Verifikasi kode 6 digit + cegah pemakaian ulang kode yang sama (replay).
     */
    public function verify(User $user, string $secret, string $code): bool
    {
        $code = preg_replace('/\s+/', '', $code) ?? '';

        if (! preg_match('/^\d{6}$/', $code)) {
            return false;
        }

        if (! $this->engine->verifyKey($secret, $code, (int) config('security.two_factor.window', 1))) {
            return false;
        }

        $replayKey = "two-factor-used:{$user->getKey()}:{$code}";
        $store = Cache::store(config('cache.limiter'));

        // add() hanya berhasil jika kunci belum ada -> kode yang sama tidak bisa dipakai dua kali.
        return $store->add($replayKey, true, 120);
    }

    /**
     * Gunakan satu recovery code (sekali pakai). Return true jika valid.
     */
    public function useRecoveryCode(User $user, string $code): bool
    {
        $code = strtoupper(trim($code));
        $codes = (array) ($user->two_factor_recovery_codes ?? []);

        foreach ($codes as $i => $stored) {
            if (hash_equals((string) $stored, $code)) {
                unset($codes[$i]);
                $user->forceFill(['two_factor_recovery_codes' => array_values($codes)])->save();

                return true;
            }
        }

        return false;
    }

    /**
     * @return list<string>
     */
    public function generateRecoveryCodes(int $count = 8): array
    {
        return collect(range(1, $count))
            ->map(fn () => strtoupper(Str::random(5).'-'.Str::random(5)))
            ->all();
    }
}
