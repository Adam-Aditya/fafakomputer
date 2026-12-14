<?php

namespace App\Models;

use App\Support\Audit\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tipe atribut hasil cast (untuk analisis statis Larastan).
 *
 * @property \Illuminate\Support\Carbon|null $scheduled_date
 * @property array<string, mixed>|null $initial_condition_notes
 * @property array<string, mixed>|null $images_before_after
 * @property string|null $temp_before_celsius
 * @property string|null $temp_after_celsius
 * @property bool $is_using_free_voucher
 * @property string $total_price
 * @property \Illuminate\Support\Carbon|null $privacy_consent_at
 * @property \Illuminate\Support\Carbon|null $anonymized_at
 */
class Booking extends Model
{
    use Auditable, HasFactory;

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
        'privacy_consent_at',
        'privacy_policy_version',
        'anonymized_at',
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
            'privacy_consent_at' => 'datetime',
            'anonymized_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke akun Member (bisa bernilai null jika transaksi berasal dari Guest).
     */
    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Item perbaikan / suku cadang yang diambil pada tiket servis ini.
     */
    /** @return HasMany<BookingItem, $this> */
    public function bookingItems(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    /**
     * Alias relasi items() untuk kemudahan sintaks.
     */
    /** @return HasMany<BookingItem, $this> */
    public function items(): HasMany
    {
        return $this->bookingItems();
    }

    /**
     * Log mutasi loyalty yang terhubung dengan tiket servis ini.
     */
    /** @return HasMany<LoyaltyLog, $this> */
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

