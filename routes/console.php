<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// [Indeks KAMI 6.15] Pemulihan darurat 2FA: hanya bisa dijalankan oleh pihak
// yang punya akses server/database. Admin wajib setup ulang 2FA saat login berikutnya.
Artisan::command('security:reset-2fa {username}', function (string $username) {
    $user = \App\Models\User::where('username', strtolower($username))->first();

    if (! $user) {
        $this->error("User '{$username}' tidak ditemukan.");

        return 1;
    }

    $user->forceFill([
        'two_factor_secret' => null,
        'two_factor_recovery_codes' => null,
        'two_factor_confirmed_at' => null,
        'remember_token' => null,
    ])->saveQuietly();

    \App\Support\Audit\AuditLogger::log('staff_two_factor_reset', "Mereset 2FA staf {$user->username} lewat terminal", $user);

    $this->info("2FA untuk '{$user->username}' direset. User wajib mendaftarkan ulang 2FA saat login.");

    return 0;
})->purpose('Reset 2FA akun admin yang kehilangan perangkat authenticator');

// [Indeks KAMI 7.15] Retensi data dijadwalkan harian 02:00 WIB (hosting dengan cron
// `* * * * * php artisan schedule:run`). Di Vercel dipicu lewat vercel.json "crons".
Schedule::command('privacy:purge-bookings')->dailyAt('02:00')->timezone('Asia/Jakarta')->withoutOverlapping();
Schedule::command('audit:prune')->dailyAt('02:15')->timezone('Asia/Jakarta')->withoutOverlapping();
