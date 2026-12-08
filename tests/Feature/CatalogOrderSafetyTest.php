<?php

namespace Tests\Feature;

use App\Models\CatalogItem;
use App\Models\SiteSetting;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogOrderSafetyTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_with_invalid_catalog_item_id_returns_validation_error(): void
    {
        $this->from(route('catalog.index'))
            ->post(route('catalog.order'), ['catalog_item_id' => 'abc'])
            ->assertRedirect(route('catalog.index'))
            ->assertSessionHasErrors('catalog_item_id');
    }

    public function test_inactive_catalog_item_cannot_be_ordered(): void
    {
        $item = CatalogItem::create([
            'category' => 'sparepart',
            'product_type' => 'digital',
            'name' => 'Lisensi Lama',
            'slug' => 'lisensi-lama',
            'description' => 'Sudah tidak dijual',
            'price_min' => 100000,
            'warranty_days' => 0,
            'is_active' => false,
        ]);

        $this->from(route('catalog.index'))
            ->post(route('catalog.order'), [
                'catalog_item_id' => $item->id,
                'quantity' => 1,
                'customer_name' => 'Tes',
                'customer_wa' => '081234567890',
            ])
            ->assertSessionHasErrors('catalog_item_id');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booked_slots_rejects_invalid_date(): void
    {
        $this->getJson(route('booking.booked-slots', ['date' => 'abc']))
            ->assertStatus(422);

        $this->getJson(route('booking.booked-slots', ['date' => now()->toDateString()]))
            ->assertOk()
            ->assertJsonPath('booked_slots', []);
    }

    public function test_voucher_is_still_valid_on_its_expiry_date(): void
    {
        $voucher = Voucher::create([
            'code' => 'HARIINI',
            'discount_type' => 'fixed',
            'discount_value' => 10000,
            'expires_at' => now()->toDateString(),
            'is_active' => true,
        ]);

        $this->assertNull($voucher->fresh()->validateForSubtotal(50000));

        $voucher->update(['expires_at' => now()->subDay()->toDateString()]);
        $this->assertNotNull($voucher->fresh()->validateForSubtotal(50000));
    }

    public function test_catalog_hides_and_rejects_courier_when_pickup_service_off(): void
    {
        $item = CatalogItem::create([
            'category' => 'sparepart',
            'product_type' => 'physical',
            'name' => 'SSD NVMe 512GB',
            'slug' => 'ssd-nvme-512gb',
            'description' => 'SSD NVMe Gen 4',
            'price_min' => 500000,
            'warranty_days' => 7,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->get(route('catalog.index'))->assertSee('<option value="pickup_courier"', false);

        SiteSetting::setValue('pickup_service_enabled', '0');

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertDontSee('<option value="pickup_courier"', false);

        $payload = [
            'catalog_item_id' => $item->id,
            'quantity' => 1,
            'customer_name' => 'Tes',
            'customer_wa' => '081234567890',
            'installation_option' => 'part_only',
            'laptop_brand_series' => 'ASUS TUF',
            'pickup_address' => 'Jl. Contoh No. 1',
            'scheduled_date' => now()->addDay()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00',
        ];

        $this->post(route('catalog.order'), $payload + ['delivery_method' => 'pickup_courier'])
            ->assertSessionHasErrors('delivery_method');
        $this->assertDatabaseCount('bookings', 0);

        $this->post(route('catalog.order'), $payload + ['delivery_method' => 'drop_off_delivery'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_admin_can_set_waiting_payment_and_tracking_shows_whatsapp_payment_cta(): void
    {
        $admin = \App\Models\User::factory()->create([
            'role' => 'admin',
            'username' => 'admin_wp',
        ]);

        $booking = \App\Models\Booking::create([
            'ticket_code' => 'FK-202612-777',
            'customer_name' => 'Budi',
            'customer_wa' => '081234567899',
            'laptop_brand_series' => 'Lenovo Legion',
            'issue_complaint' => 'Repasta',
            'delivery_method' => 'drop_off_delivery',
            'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00',
            'status' => 'testing_qc',
            'total_price' => 75000,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.bookings.update', $booking), [
                'status' => 'waiting_payment',
                'total_price' => 75000,
            ])
            ->assertRedirect(route('admin.bookings.index'));

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'waiting_payment',
        ]);

        $this->get(route('tracking.index', [
            'ticket_code' => 'FK-202612-777',
            'customer_wa' => '081234567899',
        ]))
            ->assertOk()
            ->assertSee('Menunggu Pembayaran')
            ->assertSee('Bayar via WhatsApp')
            ->assertSee('https://wa.me/62895365035256?text=', false);
    }
}
