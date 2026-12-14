<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Support\Audit\AuditLogger;
use App\Support\Privacy\BookingAnonymizer;
use Illuminate\Console\Command;

/**
 * [Indeks KAMI 7.15] Retensi data pribadi booking.
 *
 * Booking yang tidak ada aktivitas (updated_at) lebih dari N bulan
 * dianonimkan (default) atau dihapus (--mode=delete).
 */
class PurgeBookingPersonalData extends Command
{
    protected $signature = 'privacy:purge-bookings
        {--months= : Batas umur data dalam bulan (default: config security.privacy.booking_retention_months)}
        {--mode=anonymize : anonymize = hapus identitas, simpan data transaksi; delete = hapus seluruh booking}
        {--dry-run : Hanya tampilkan jumlah yang akan diproses}';

    protected $description = 'Anonimkan/hapus data pribadi booking yang melewati masa retensi';

    public function handle(): int
    {
        $months = (int) ($this->option('months') ?: config('security.privacy.booking_retention_months'));
        $mode = (string) $this->option('mode');

        if ($months < 1 || ! in_array($mode, ['anonymize', 'delete'], true)) {
            $this->error('Opsi tidak valid: --months minimal 1, --mode anonymize|delete.');

            return self::INVALID;
        }

        $cutoff = now()->subMonths($months);
        $query = Booking::query()
            ->whereNull('anonymized_at')
            ->where('updated_at', '<', $cutoff);

        $total = (clone $query)->count();
        $this->info("Booking tanpa aktivitas sejak {$cutoff->toDateString()} ({$months} bulan): {$total}");

        if ($this->option('dry-run') || $total === 0) {
            return self::SUCCESS;
        }

        $processed = 0;
        $query->chunkById(200, function ($bookings) use ($mode, &$processed) {
            foreach ($bookings as $booking) {
                if ($mode === 'delete') {
                    BookingAnonymizer::anonymize($booking); // hapus foto dulu
                    $booking->bookingItems()->delete();
                    $booking->deleteQuietly();
                } else {
                    BookingAnonymizer::anonymize($booking);
                }
                $processed++;
            }
        });

        AuditLogger::log('retention_purge', "Retensi {$months} bulan: {$processed} booking di-{$mode}.", actor: null);
        $this->info("Selesai: {$processed} booking di-{$mode}.");

        return self::SUCCESS;
    }
}
