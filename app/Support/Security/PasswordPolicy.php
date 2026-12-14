<?php

namespace App\Support\Security;

use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * [Indeks KAMI 6.15] Satu sumber aturan & pesan password kuat.
 * Aturan dasarnya didefinisikan di AppServiceProvider::configurePasswordPolicy().
 */
class PasswordPolicy
{
    /**
     * @return array<int, mixed>
     */
    public static function rules(): array
    {
        return ['required', 'string', 'confirmed', Password::defaults()];
    }

    /**
     * @return array<string, string>
     */
    public static function messages(string $field = 'password'): array
    {
        $min = (int) config('security.password.min_length');

        return [
            "{$field}.confirmed" => 'Konfirmasi password tidak cocok.',
            "{$field}.min" => "Password minimal {$min} karakter.",
            "{$field}.password.mixed" => 'Password wajib memuat huruf besar dan huruf kecil.',
            "{$field}.password.numbers" => 'Password wajib memuat minimal satu angka.',
            "{$field}.password.uncompromised" => 'Password ini pernah muncul dalam kebocoran data publik. Gunakan password lain.',
        ];
    }

    /**
     * Password acak sementara yang memenuhi kebijakan (untuk reset oleh admin).
     */
    public static function generateTemporary(int $length = 14): string
    {
        do {
            $password = Str::password($length, letters: true, numbers: true, symbols: false);
        } while (! preg_match('/[a-z]/', $password) || ! preg_match('/[A-Z]/', $password) || ! preg_match('/\d/', $password));

        return $password;
    }

    public static function hint(): string
    {
        $min = (int) config('security.password.min_length');

        return "Min. {$min} karakter, kombinasi huruf besar, huruf kecil, dan angka. Password yang pernah bocor di internet akan ditolak.";
    }
}
