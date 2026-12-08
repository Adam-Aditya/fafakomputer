<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\BookingController as PublicBookingController;
use App\Http\Controllers\CatalogController as PublicCatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [PublicCatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/check-voucher', [PublicCatalogController::class, 'checkVoucher'])->name('catalog.check-voucher');
Route::post('/katalog/order', [PublicCatalogController::class, 'order'])->name('catalog.order');
Route::get('/booking/booked-slots', [PublicBookingController::class, 'bookedSlots'])->name('booking.booked-slots');
Route::post('/booking', [PublicBookingController::class, 'store'])->name('booking.store');
Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.alt');
        Route::post('/settings/toggle-pickup', [DashboardController::class, 'togglePickupService'])->name('settings.toggle-pickup');

        // Layanan Treatment & Katalog Barang
        Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
        Route::get('/katalog', [CatalogController::class, 'katalog'])->name('katalog.index');
        Route::post('/catalog', [CatalogController::class, 'store'])->name('catalog.store');
        Route::put('/catalog/{catalogItem}', [CatalogController::class, 'update'])->name('catalog.update');
        Route::delete('/catalog/{catalogItem}', [CatalogController::class, 'destroy'])->name('catalog.destroy');

        // Voucher Katalog
        Route::post('/vouchers', [VoucherController::class, 'store'])->name('vouchers.store');
        Route::delete('/vouchers/{voucher}', [VoucherController::class, 'destroy'])->name('vouchers.destroy');

        // Kelola Booking Servis
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::put('/bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');

        // Member & Loyalty 5x
        Route::get('/members', [MemberController::class, 'index'])->name('members.index');
        Route::get('/members/{user}/logs', [MemberController::class, 'logs'])->name('members.logs');
        Route::put('/members/{user}/reset-password', [MemberController::class, 'resetPassword'])->name('members.reset-password');
        Route::delete('/members/{user}', [MemberController::class, 'destroy'])->name('members.destroy');

        // Laporan Dinamis & Export PDF
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    });
});
