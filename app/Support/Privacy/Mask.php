<?php

namespace App\Support\Privacy;

use Illuminate\Support\Str;

/**
 * [Indeks KAMI 5.29] Penyamaran (masking) data pribadi untuk tampilan publik.
 */
class Mask
{
    /** 081234567890 -> 0812*****890 */
    public static function phone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?? '';
        $len = strlen($digits);

        if ($len === 0) {
            return '-';
        }
        if ($len <= 7) {
            return str_repeat('*', $len);
        }

        return substr($digits, 0, 4).str_repeat('*', $len - 7).substr($digits, -3);
    }

    /** "Jl. Merdeka No. 10, Bandung" -> "Jl. Merdeka ***" */
    public static function address(?string $address): string
    {
        $words = preg_split('/\s+/', trim((string) $address), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if ($words === []) {
            return '-';
        }

        return implode(' ', array_slice($words, 0, 2)).' ***';
    }

    /** "Budi Santoso Wijaya" -> "Budi S*** W***" */
    public static function name(?string $name): string
    {
        $words = preg_split('/\s+/', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return collect($words)
            ->map(fn (string $w, int $i) => $i === 0 ? $w : Str::substr($w, 0, 1).'***')
            ->implode(' ') ?: '-';
    }

    /** Samarkan pola nomor telepon (>= 8 digit) di dalam teks bebas. */
    public static function freeText(?string $text): string
    {
        return (string) preg_replace_callback(
            '/(?:\+?\d[\d\s\-]{6,}\d)/',
            fn (array $m) => self::phone($m[0]),
            (string) $text
        );
    }
}
