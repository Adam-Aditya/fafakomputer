<?php

namespace App\Models;

use App\Support\Audit\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    use Auditable;

    protected $fillable = ['key', 'value'];

    public static function getBool(string $key, bool $default = true): bool
    {
        if (!Schema::hasTable('site_settings')) {
            return $default;
        }

        $record = static::where('key', $key)->first();
        if (!$record) {
            return $default;
        }

        return filter_var($record->value, FILTER_VALIDATE_BOOLEAN);
    }

    public static function setValue(string $key, string $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
