<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Support\Audit\AuditLogger;
use Illuminate\Console\Command;

/**
 * [Indeks KAMI 6.11 / 7.15] Hapus audit log yang melewati masa simpan.
 */
class PruneAuditLogs extends Command
{
    protected $signature = 'audit:prune {--months= : Masa simpan (default: config security.privacy.audit_log_retention_months)}';

    protected $description = 'Hapus audit log yang lebih tua dari masa retensi';

    public function handle(): int
    {
        $months = max(1, (int) ($this->option('months') ?: config('security.privacy.audit_log_retention_months')));

        // Query builder delete (bukan per-model) karena model AuditLog menolak delete per baris.
        $deleted = AuditLog::query()->where('created_at', '<', now()->subMonths($months))->delete();

        AuditLogger::log('retention_purge', "Retensi audit log {$months} bulan: {$deleted} entri dihapus.", actor: null);
        $this->info("{$deleted} entri audit log dihapus.");

        return self::SUCCESS;
    }
}
