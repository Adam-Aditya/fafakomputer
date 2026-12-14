<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

/**
 * [Indeks KAMI 6.9–6.11] Catatan audit (append-only).
 */
class AuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Integritas log: entri yang sudah tercatat tidak boleh diubah lewat aplikasi.
        static::updating(fn () => throw new LogicException('Audit log tidak boleh diubah.'));
        static::deleting(fn () => throw new LogicException('Audit log tidak boleh dihapus lewat aplikasi.'));
    }

    /** @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, $this> */
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function eventLabels(): array
    {
        return [
            'login_success' => 'Login berhasil',
            'login_failed' => 'Login gagal',
            'logout' => 'Logout',
            'lockout' => 'Lockout (terlalu banyak gagal)',
            'two_factor_enabled' => '2FA diaktifkan',
            'password_changed' => 'Password diganti',
            'created' => 'Data dibuat',
            'updated' => 'Data diubah',
            'deleted' => 'Data dihapus',
            'data_exported' => 'Ekspor data pribadi',
            'account_deleted' => 'Akun dihapus pemilik',
            'retention_purge' => 'Pembersihan retensi data',
            'staff_created' => 'Staf dibuat',
            'staff_role_changed' => 'Role staf diubah',
            'staff_password_reset' => 'Password staf direset',
            'staff_two_factor_reset' => '2FA staf direset',
            'staff_deactivated' => 'Staf dinonaktifkan',
            'staff_activated' => 'Staf diaktifkan kembali',
        ];
    }
}
