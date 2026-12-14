<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $item_name_snapshot
 * @property string $agreed_price
 * @property \Illuminate\Support\Carbon|null $warranty_until
 */
class BookingItem extends Model
{
    use HasFactory;

    protected $table = 'booking_items';

    protected $fillable = [
        'booking_id',
        'catalog_item_id',
        'item_name_snapshot',
        'agreed_price',
        'warranty_until',
    ];

    protected function casts(): array
    {
        return [
            'agreed_price' => 'decimal:2',
            'warranty_until' => 'date',
        ];
    }

    /**
     * Tiket booking induk.
     */
    /** @return BelongsTo<Booking, $this> */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Master katalog layanan / spare part terkait.
     */
    /** @return BelongsTo<CatalogItem, $this> */
    public function catalogItem(): BelongsTo
    {
        return $this->belongsTo(CatalogItem::class);
    }
}

