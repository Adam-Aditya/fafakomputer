<?php

use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Account\PasswordController as AccountPasswordController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TwoFactorController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\BookingController as PublicBookingController;
use App\Http\Controllers\CatalogController as PublicCatalogController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [PublicCatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/check-voucher', [PublicCatalogController::class, 'checkVoucher'])->name('catalog.check-voucher');
Route::post('/katalog/order', [PublicCatalogController::class, 'order'])->middleware('throttle:public-form')->name('catalog.order');
Route::get('/booking/booked-slots', [PublicBookingController::class, 'bookedSlots'])->name('booking.booked-slots');
Route::post('/booking', [PublicBookingController::class, 'store'])->middleware('throttle:public-form')->name('booking.store');
// [Indeks KAMI 7.15] Pemicu retensi data untuk Vercel Cron (butuh Bearer CRON_SECRET)
Route::get('/internal/cron/retention', [CronController::class, 'retention'])->middleware('throttle:10,1')->name('cron.retention');

// [Indeks KAMI 5.14 / 7.10] Pemberitahuan privasi (UU PDP)
Route::view('/kebijakan-privasi', 'pages.privacy-policy')->name('privacy.policy');
Route::get('/tracking', [TrackingController::class, 'index'])->middleware('throttle:tracking')->name('tracking.index');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:public-form')->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Akun pengguna (member & staf)
Route::middleware(['auth', 'auth.session'])->prefix('akun')->name('account.')->group(function () {
    // [Indeks KAMI 7.11–7.14] Hak subjek data: lihat, ubah, hapus akun
    Route::get('/', [AccountController::class, 'show'])->name('show');
    Route::put('/', [AccountController::class, 'update'])->middleware('throttle:public-form')->name('update');
    Route::delete('/', [AccountController::class, 'destroy'])->middleware('throttle:public-form')->name('destroy');

    // [Indeks KAMI 6.15] Ganti password / wajib ganti setelah reset admin
    Route::get('/password', [AccountPasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [AccountPasswordController::class, 'update'])->middleware('throttle:public-form')->name('password.update');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.submit');

    // [Indeks KAMI 6.15] Verifikasi dua langkah (TOTP) untuk akun panel admin
    Route::middleware('throttle:login')->group(function () {
        Route::get('/two-factor/setup', [TwoFactorController::class, 'showSetup'])->name('two-factor.setup');
        Route::post('/two-factor/setup', [TwoFactorController::class, 'confirmSetup'])->name('two-factor.setup.confirm');
        Route::get('/two-factor/challenge', [TwoFactorController::class, 'showChallenge'])->name('two-factor.challenge');
        Route::post('/two-factor/challenge', [TwoFactorController::class, 'verifyChallenge'])->name('two-factor.challenge.verify');
    });

    Route::middleware(['auth', 'auth.session', 'admin', 'admin.idle', 'admin.2fa'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/two-factor/recovery-codes', [TwoFactorController::class, 'showRecoveryCodes'])->name('two-factor.recovery-codes');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.alt');
        Route::post('/settings/toggle-pickup', [DashboardController::class, 'togglePickupService'])->middleware('can:manage-settings')->name('settings.toggle-pickup');

        // Layanan Treatment & Katalog Barang
        Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
        Route::get('/katalog', [CatalogController::class, 'katalog'])->name('katalog.index');
        Route::post('/catalog', [CatalogController::class, 'store'])->name('catalog.store');
        Route::put('/catalog/{catalogItem}', [CatalogController::class, 'update'])->name('catalog.update');
        Route::delete('/catalog/{catalogItem}', [CatalogController::class, 'destroy'])->name('catalog.destroy');

        // Voucher Katalog (khusus admin)
        Route::middleware('can:manage-vouchers')->group(function () {
            Route::post('/vouchers', [VoucherController::class, 'store'])->name('vouchers.store');
            Route::delete('/vouchers/{voucher}', [VoucherController::class, 'destroy'])->name('vouchers.destroy');
        });

        // Kelola Booking Servis
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::put('/bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');

        // Member & Loyalty 5x (khusus admin)
        Route::middleware('can:manage-members')->group(function () {
            Route::get('/members', [MemberController::class, 'index'])->name('members.index');
            Route::get('/members/{user}/logs', [MemberController::class, 'logs'])->name('members.logs');
            Route::put('/members/{user}/reset-password', [MemberController::class, 'resetPassword'])->name('members.reset-password');
            Route::delete('/members/{user}', [MemberController::class, 'destroy'])->name('members.destroy');
        });

        // [Indeks KAMI 5.16 / 6.15] Kelola Staf: akun admin & teknisi (khusus admin)
        Route::middleware('can:manage-staff')->prefix('staff')->name('staff.')->group(function () {
            Route::get('/', [StaffController::class, 'index'])->name('index');
            Route::post('/', [StaffController::class, 'store'])->name('store');
            Route::put('/{user}/role', [StaffController::class, 'updateRole'])->name('role');
            Route::put('/{user}/reset-password', [StaffController::class, 'resetPassword'])->name('reset-password');
            Route::put('/{user}/reset-two-factor', [StaffController::class, 'resetTwoFactor'])->name('reset-two-factor');
            Route::put('/{user}/deactivate', [StaffController::class, 'deactivate'])->name('deactivate');
            Route::put('/{user}/activate', [StaffController::class, 'activate'])->name('activate');
        });

        // Laporan Dinamis & Export PDF (khusus admin)
        Route::middleware('can:view-reports')->group(function () {
            Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
        });

        // [Indeks KAMI 6.10] Audit log (khusus admin, read-only)
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->middleware('can:view-audit-logs')->name('audit-logs.index');
    });
});
