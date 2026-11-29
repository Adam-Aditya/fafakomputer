<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'ticket_code',
        'user_id',
        'customer_name',
        'customer_wa',
        'laptop_brand_series',
        'issue_complaint',
        'delivery_method',
        'pickup_address',
        'scheduled_date',
        'scheduled_time_slot',
        'status',
        'initial_condition_notes',
        'images_before_after',
        'temp_before_celsius',
        'temp_after_celsius',
        'final_temp_drop',
        'is_using_free_voucher',
        'total_price',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
            'initial_condition_notes' => 'array',
            'images_before_after' => 'array',
            'temp_before_celsius' => 'decimal:2',
            'temp_after_celsius' => 'decimal:2',
            'is_using_free_voucher' => 'boolean',
            'total_price' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke akun Member (bisa bernilai null jika transaksi berasal dari Guest).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Item perbaikan / suku cadang yang diambil pada tiket servis ini.
     */
    public function bookingItems(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    /**
     * Alias relasi items() untuk kemudahan sintaks.
     */
    public function items(): HasMany
    {
        return $this->bookingItems();
    }

    /**
     * Log mutasi loyalty yang terhubung dengan tiket servis ini.
     */
    public function loyaltyLogs(): HasMany
    {
        return $this->hasMany(LoyaltyLog::class);
    }

    /**
     * Cek apakah pemesanan ini dilakukan oleh Tamu (Guest) tanpa akun.
     */
    public function isGuest(): bool
    {
        return is_null($this->user_id);
    }
}

