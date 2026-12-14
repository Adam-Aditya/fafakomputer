<?php

namespace App\Support\Audit;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * [Indeks KAMI 6.9–6.11] Pencatat audit terpusat.
 */
class AuditLogger
{
    /** Kolom yang tidak pernah disimpan nilainya di audit log. */
    public const SENSITIVE = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes', 'current_password', 'password_confirmation'];

    public static function log(
        string $event,
        ?string $description = null,
        ?Model $subject = null,
        array $oldValues = [],
        array $newValues = [],
        ?User $actor = null,
    ): void {
        $actor ??= auth()->user();
        $request = app()->runningInConsole() && ! app()->runningUnitTests() ? null : request();

        try {
            AuditLog::create([
                'event' => $event,
                'user_id' => $actor?->getKey(),
                'user_name' => $actor ? ($actor->username ?: $actor->name) : null,
                'user_role' => $actor?->role,
                'auditable_type' => $subject ? class_basename($subject) : null,
                'auditable_id' => $subject?->getKey(),
                'description' => $description ? Str::limit($description, 497) : null,
                'old_values' => self::sanitize($oldValues) ?: null,
                'new_values' => self::sanitize($newValues) ?: null,
                'ip_address' => $request?->ip(),
                'user_agent' => $request ? Str::limit((string) $request->userAgent(), 497) : 'console',
                'method' => $request?->method(),
                'path' => $request ? Str::limit('/'.ltrim($request->path(), '/'), 497) : null,
            ]);
        } catch (\Throwable $e) {
            // Kegagalan audit tidak boleh mematikan transaksi utama, tetapi wajib terlihat di log server.
            Log::error('Gagal menulis audit log', ['event' => $event, 'error' => $e->getMessage()]);
        }
    }

    public static function sanitize(array $values): array
    {
        foreach ($values as $key => $value) {
            if (in_array($key, self::SENSITIVE, true)) {
                $values[$key] = '[disamarkan]';
            }
        }

        return $values;
    }
}
