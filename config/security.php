<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi Keamanan fafakomputer (acuan: Indeks KAMI BSSN)
|--------------------------------------------------------------------------
|
| Seluruh parameter kontrol keamanan dipusatkan di sini supaya mudah
| diaudit. Nilai sensitif selalu dibaca dari environment, tidak pernah
| ditulis langsung di kode.
|
*/

return [

    // [5.15 / 6.15] Akun admin awal dibuat lewat AdminUserSeeder dari env,
    // tidak ada kredensial bawaan di kode/migration.
    'initial_admin' => [
        'name' => env('ADMIN_NAME', 'Administrator'),
        'username' => env('ADMIN_USERNAME'),
        'email' => env('ADMIN_EMAIL'),
        'phone_wa' => env('ADMIN_PHONE_WA'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    // [5.14 / 7.10–7.15] Pelindungan Data Pribadi (UU No. 27/2022).
    'privacy' => [
        'policy_version' => env('PRIVACY_POLICY_VERSION', '2026-12-14'),
        'contact_whatsapp' => env('PRIVACY_CONTACT_WA', '62895365035256'),
        'contact_email' => env('PRIVACY_CONTACT_EMAIL', 'hello@fafakomputer.web.id'),
        // Data booking (PII) dianonimkan setelah N bulan sejak booking selesai/dibatalkan.
        'booking_retention_months' => (int) env('BOOKING_RETENTION_MONTHS', 24),
        // Audit log disimpan N bulan, lalu dihapus oleh perintah retensi.
        'audit_log_retention_months' => (int) env('AUDIT_LOG_RETENTION_MONTHS', 12),
    ],

    // [6.15] Kebijakan password (dipakai lewat Password::defaults()).
    'password' => [
        'min_length' => (int) env('SECURITY_PASSWORD_MIN', 10),
        'check_breached' => (bool) env('SECURITY_PASSWORD_CHECK_BREACHED', true),
    ],

    // [6.15] 2FA (TOTP, RFC 6238) wajib untuk role panel admin.
    'two_factor' => [
        'required_roles' => ['admin', 'technician'],
        'issuer' => env('TWO_FACTOR_ISSUER', 'fafakomputer'),
        'window' => 1, // toleransi +/- 1 langkah 30 detik (selisih jam perangkat)
        'pending_ttl_seconds' => 300, // batas waktu isi kode setelah password benar
    ],

    // [6.19] HTTP security headers (App\Http\Middleware\SecurityHeaders).
    'headers' => [
        // true = CSP hanya melapor (tidak memblokir) — gunakan sementara saat uji coba.
        'csp_report_only' => (bool) env('CSP_REPORT_ONLY', false),
        'hsts_max_age' => (int) env('HSTS_MAX_AGE', 31536000), // 1 tahun
    ],

    // [6.17] Sesi panel admin otomatis berakhir jika tidak ada aktivitas.
    'admin_idle_timeout_minutes' => (int) env('ADMIN_IDLE_TIMEOUT', 30),

    // [6.16] Lockout setelah N kali gagal (login admin/member & form tracking).
    'lockout' => [
        'max_attempts' => (int) env('SECURITY_LOCKOUT_ATTEMPTS', 5),
        'decay_seconds' => (int) env('SECURITY_LOCKOUT_SECONDS', 900), // 15 menit
    ],

    // [6.16] Throttle kasar per IP (request/menit) di level route.
    'throttle' => [
        'login_per_minute' => (int) env('SECURITY_LOGIN_PER_MINUTE', 10),
        'tracking_per_minute' => (int) env('SECURITY_TRACKING_PER_MINUTE', 20),
        'public_form_per_minute' => (int) env('SECURITY_FORM_PER_MINUTE', 10),
    ],

];
