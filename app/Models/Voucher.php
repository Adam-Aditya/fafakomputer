<?php

namespace App\Models;

use App\Support\Audit\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $discount_value
 * @property string $min_purchase
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property bool $is_active
 */
class Voucher extends Model
{
    use Auditable, HasFactory;

    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'max_uses',
        'used_count',
        'min_purchase',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'min_purchase' => 'decimal:2',
            'expires_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Cek apakah voucher valid untuk subtotal belanja tertentu.
     */
    public function validateForSubtotal(float $subtotal): ?string
    {
        if (!$this->is_active) {
            return 'Voucher sedang tidak aktif.';
        }

        if ($this->expires_at && $this->expires_at->copy()->endOfDay()->isPast()) {
            return 'Voucher sudah melewati batas tanggal berlaku.';
        }

        if (!is_null($this->max_uses) && $this->used_count >= $this->max_uses) {
            return 'Kuota pengguna voucher ini sudah habis.';
        }

        if ($subtotal < (float) $this->min_purchase) {
            return 'Minimal belanja Rp ' . number_format((float) $this->min_purchase, 0, ',', '.') . ' untuk memakai voucher ini.';
        }

        return null;
    }

    /**
     * Hitung nominal potongan berdasarkan tipe (fixed / percent).
     */
    public function calculateDiscount(float $subtotal): float
    {
        if ($this->discount_type === 'percent') {
            $percent = min(100, max(0, (float) $this->discount_value));
            return round($subtotal * ($percent / 100));
        }

        return min($subtotal, max(0, (float) $this->discount_value));
    }
}
