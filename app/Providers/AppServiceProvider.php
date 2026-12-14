<?php

namespace App\Providers;

use App\Listeners\RecordAuthenticationEvents;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');

            // [Indeks KAMI 6.26] Mode debug membocorkan stack trace & env: tidak boleh aktif di production.
            if (config('app.debug')) {
                config(['app.debug' => false]);
                Log::warning('APP_DEBUG=true terdeteksi di production dan dipaksa nonaktif.');
            }
        }

        $this->configureRateLimiting();
        $this->configurePasswordPolicy();
        $this->configureAuthorization();

        // [Indeks KAMI 6.9–6.11] Audit login berhasil/gagal, logout, lockout.
        Event::subscribe(RecordAuthenticationEvents::class);
    }

    /**
     * [Indeks KAMI 6.15 / 5.16] Pemisahan hak akses (least privilege).
     *  - admin      : semua fitur panel.
     *  - technician : dashboard, booking/progres servis, katalog layanan & barang.
     *                 TIDAK boleh kelola member, staf, voucher, laporan, pengaturan, audit log.
     */
    private function configureAuthorization(): void
    {
        foreach (['manage-members', 'manage-staff', 'manage-vouchers', 'view-reports', 'manage-settings', 'view-audit-logs'] as $ability) {
            Gate::define($ability, fn (User $user) => $user->isAdmin());
        }
    }

    /**
     * [Indeks KAMI 6.15] Kebijakan password: min. 10 karakter, huruf besar &
     * kecil, angka, dan tidak terdaftar di database kebocoran (HaveIBeenPwned,
     * k-anonymity: hanya 5 karakter awal hash SHA-1 yang dikirim).
     */
    private function configurePasswordPolicy(): void
    {
        Password::defaults(function () {
            $rule = Password::min(config('security.password.min_length'))
                ->mixedCase()
                ->numbers();

            return config('security.password.check_breached')
                ? $rule->uncompromised()
                : $rule;
        });
    }

    /**
     * [Indeks KAMI 6.16] Throttle per IP di level route. Lockout per akun
     * (5x gagal) ditangani App\Support\Security\BruteForceGuard.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(config('security.throttle.login_per_minute'))->by($request->ip()));
        RateLimiter::for('tracking', fn (Request $request) => Limit::perMinute(config('security.throttle.tracking_per_minute'))->by($request->ip()));
        RateLimiter::for('public-form', fn (Request $request) => Limit::perMinute(config('security.throttle.public_form_per_minute'))->by($request->ip()));
    }
}
