<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'phone_wa',
        'password',
        'role',
        'service_stamp_count',
        'free_service_voucher',
        'member_tier',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'service_stamp_count' => 'integer',
            'free_service_voucher' => 'integer',
        ];
    }

    /**
     * Relasi ke seluruh riwayat booking servis milik member.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Relasi ke riwayat mutasi stamp / reward loyalti.
     */
    public function loyaltyLogs(): HasMany
    {
        return $this->hasMany(LoyaltyLog::class);
    }

    // Accessor alias untuk kompatibilitas
    public function getLoyaltyStampsAttribute(): int
    {
        return (int) $this->service_stamp_count;
    }

    public function getFreeServiceVouchersAttribute(): int
    {
        return (int) $this->free_service_voucher;
    }
}
