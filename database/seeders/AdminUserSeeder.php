<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Membuat / memperbarui akun admin awal dari environment variable.
 *
 * Wajib diisi sebelum menjalankan seeder:
 *   ADMIN_USERNAME, ADMIN_EMAIL, ADMIN_PASSWORD (opsional: ADMIN_NAME, ADMIN_PHONE_WA)
 *
 * Jalankan: php artisan db:seed --class=AdminUserSeeder
 * Setelah berhasil, hapus ADMIN_PASSWORD dari environment.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $cfg = config('security.initial_admin');

        if (empty($cfg['username']) || empty($cfg['email']) || empty($cfg['password'])) {
            $this->command->warn('AdminUserSeeder dilewati: ADMIN_USERNAME, ADMIN_EMAIL, dan ADMIN_PASSWORD belum diisi di environment.');

            return;
        }

        $validator = Validator::make(
            ['password' => $cfg['password'], 'email' => $cfg['email']],
            [
                'email' => ['required', 'email'],
                // Seeder berjalan di CLI, jadi cek kebocoran (HIBP) dimatikan agar tidak bergantung jaringan.
                'password' => ['required', Password::min(12)->letters()->mixedCase()->numbers()->symbols()],
            ]
        );

        if ($validator->fails()) {
            throw new \RuntimeException('ADMIN_PASSWORD/ADMIN_EMAIL tidak memenuhi syarat: '.implode(' ', $validator->errors()->all()));
        }

        $admin = User::where('username', strtolower($cfg['username']))
            ->orWhere('email', $cfg['email'])
            ->first() ?? new User;

        $admin->forceFill([
            'name' => $cfg['name'],
            'username' => strtolower($cfg['username']),
            'email' => $cfg['email'],
            'phone_wa' => $cfg['phone_wa'] ?: $admin->phone_wa,
            'password' => Hash::make($cfg['password']),
            // Password ini ditetapkan sengaja oleh operator, jadi tidak perlu dipaksa ganti lagi.
            'must_change_password' => false,
            'password_changed_at' => now(),
            'role' => 'admin',
        ])->save();

        $this->command->info("Akun admin '{$admin->username}' siap. Hapus ADMIN_PASSWORD dari environment sekarang.");
    }
}
