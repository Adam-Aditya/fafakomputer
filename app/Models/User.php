<?php

namespace App\Models;

use App\Support\Audit\Auditable;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property string|null $two_factor_secret
 * @property array<int, string>|null $two_factor_recovery_codes
 * @property \Illuminate\Support\Carbon|null $two_factor_confirmed_at
 * @property bool $must_change_password
 * @property \Illuminate\Support\Carbon|null $password_changed_at
 * @property \Illuminate\Support\Carbon|null $privacy_consent_at
 * @property \Illuminate\Support\Carbon|null $deactivated_at
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use Auditable, HasFactory, Notifiable;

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
        'two_factor_secret',
        'two_factor_recovery_codes',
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
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
            'must_change_password' => 'boolean',
            'password_changed_at' => 'datetime',
            'privacy_consent_at' => 'datetime',
            'deactivated_at' => 'datetime',
        ];
    }

    /**
     * [Indeks KAMI 5.16] Akun yang dinonaktifkan lewat menu Kelola Staf tidak boleh login.
     */
    public function isDeactivated(): bool
    {
        return ! is_null($this->deactivated_at);
    }

    /**
     * Role yang boleh masuk panel admin (/admin).
     */
    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'technician'], true);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * [Indeks KAMI 6.15] Apakah role ini wajib memakai 2FA.
     */
    public function requiresTwoFactor(): bool
    {
        return in_array($this->role, (array) config('security.two_factor.required_roles', []), true);
    }

    public function hasTwoFactorEnabled(): bool
    {
        return ! is_null($this->two_factor_secret) && ! is_null($this->two_factor_confirmed_at);
    }

    /**
     * Relasi ke seluruh riwayat booking servis milik member.
     */
    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Relasi ke riwayat mutasi stamp / reward loyalti.
     */
    /** @return HasMany<LoyaltyLog, $this> */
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
