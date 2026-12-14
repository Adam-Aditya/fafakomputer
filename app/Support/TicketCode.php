<?php

namespace App\Support;

use App\Models\Booking;

/**
 * [Indeks KAMI 6.30] Kode tiket yang tidak dapat ditebak.
 *
 * Format: PREFIX-YYYYMM-XXXXXXXX, dengan 8 karakter acak dari CSPRNG
 * (random_int) memakai alfabet tanpa karakter ambigu (0/O, 1/I/L).
 * 31^8 ≈ 8,5 × 10^11 kombinasi per bulan (~40 bit), dan form tracking
 * tetap mewajibkan nomor WA + dibatasi lockout 5x gagal.
 */
class TicketCode
{
    private const ALPHABET = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

    private const LENGTH = 8;

    public static function generate(string $prefix): string
    {
        do {
            $code = $prefix.'-'.now()->format('Ym').'-'.self::randomSuffix();
        } while (Booking::where('ticket_code', $code)->exists());

        return $code;
    }

    private static function randomSuffix(): string
    {
        $max = strlen(self::ALPHABET) - 1;
        $suffix = '';

        for ($i = 0; $i < self::LENGTH; $i++) {
            $suffix .= self::ALPHABET[random_int(0, $max)];
        }

        return $suffix;
    }
}
