<?php

namespace App\Models;

use App\Support\Audit\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoyaltyLog extends Model
{
    use Auditable, HasFactory;

    protected $table = 'loyalty_logs';

    protected $fillable = [
        'user_id',
        'booking_id',
        'type', // earn, redeem, bonus, adjustment
        'stamps_delta', // misal: +1, -10
        'description',
    ];

    protected function casts(): array
    {
        return [
            'stamps_delta' => 'integer',
        ];
    }

    /**
     * Pengguna member yang memiliki riwayat mutasi stamp ini.
     */
    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Transaksi booking yang memicu perolehan/penggunaan stamp (bisa null jika penyesuaian manual).
     */
    /** @return BelongsTo<Booking, $this> */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}

