<?php

namespace App\Models;

use App\Support\Audit\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $price_min
 * @property string|null $price_max
 * @property array<int, array<string, mixed>>|null $subcategories
 * @property bool $is_active
 */
class CatalogItem extends Model
{
    use Auditable, HasFactory;

    protected $table = 'catalog_items';

    protected $fillable = [
        'category',
        'product_type',
        'name',
        'slug',
        'image_path',
        'badge_label',
        'highlight_metric',
        'description',
        'price_min',
        'price_max',
        'subcategories',
        'warranty_days',
        'stock',
        'stamp_reward',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_min' => 'decimal:2',
            'price_max' => 'decimal:2',
            'subcategories' => 'array',
            'warranty_days' => 'integer',
            'stock' => 'integer',
            'stamp_reward' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke transaksi booking yang menyertakan item/layanan ini.
     */
    /** @return HasMany<BookingItem, $this> */
    public function bookingItems(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }
}

