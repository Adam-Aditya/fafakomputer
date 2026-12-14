<?php

namespace App\Support\Audit;

/**
 * [Indeks KAMI 6.9–6.11] Catat create/update/delete model ketika dilakukan
 * oleh staf panel admin (admin / technician).
 */
trait Auditable
{
    /** Kolom yang perubahannya tidak perlu dicatat (noise). */
    protected static array $auditIgnored = ['updated_at', 'created_at', 'remember_token'];

    public static function bootAuditable(): void
    {
        static::created(function ($model) {
            $model->writeAudit('created', [], $model->getAttributes());
        });

        static::updated(function ($model) {
            $changes = array_diff_key($model->getChanges(), array_flip(static::$auditIgnored));
            if ($changes === []) {
                return;
            }
            $old = array_intersect_key($model->getRawOriginal(), $changes);
            $model->writeAudit('updated', $old, $changes);
        });

        static::deleted(function ($model) {
            $model->writeAudit('deleted', $model->getRawOriginal(), []);
        });
    }

    protected function writeAudit(string $event, array $old, array $new): void
    {
        $actor = auth()->user();
        if (! $actor || ! $actor->isStaff()) {
            return;
        }

        $label = class_basename($this).' #'.$this->getKey();
        $verb = ['created' => 'membuat', 'updated' => 'mengubah', 'deleted' => 'menghapus'][$event];

        AuditLogger::log($event, "{$actor->role} {$verb} {$label}", $this, $old, $new, $actor);
    }
}
