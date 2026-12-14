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
                'privacy_consent' => '1',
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
            'privacy_consent' => '1',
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

        $this->actingAsStaff($admin)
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

    public function test_member_can_claim_free_deep_clean_voucher_on_booking(): void
    {
        $member = \App\Models\User::factory()->create([
            'role' => 'customer',
            'free_service_voucher' => 1,
        ]);

        $service = CatalogItem::create([
            'category' => 'service',
            'name' => 'Deep Clean',
            'slug' => 'deep-clean-voucher-test',
            'description' => 'Layanan Deep Clean',
            'price_min' => 50000,
            'warranty_days' => 7,
            'is_active' => true,
        ]);

        $this->actingAs($member)
            ->post(route('booking.store'), [
                'privacy_consent' => '1',
                'customer_name' => $member->name,
                'customer_wa' => '081234567890',
                'laptop_brand_series' => 'ASUS Vivobook',
                'catalog_item_id' => $service->id,
                'delivery_method' => 'drop_off_delivery',
                'scheduled_date' => now()->addDay()->toDateString(),
                'scheduled_time_slot' => '09:00 - 12:00',
                'physical_condition' => 'Mulus',
                'screen_condition' => 'Normal',
                'power_status' => 'Menyala Normal',
                'use_free_voucher' => '1',
            ])
            ->assertRedirect(route('home'));

        // Sejak commit dd5a872 voucher baru dikurangi saat booking ditandai "completed"
        // (LoyaltyService); saat booking dibuat, voucher member masih utuh.
        // Pengurangan saat selesai diuji di AdminPanelTest (log `voucher_used`).
        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'free_service_voucher' => 1,
        ]);

        $this->assertDatabaseHas('bookings', [
            'user_id' => $member->id,
            'is_using_free_voucher' => 1,
            'total_price' => 0,
        ]);
    }

    public function test_admin_reports_only_sums_completed_revenue_when_unfiltered(): void
    {
        $admin = \App\Models\User::factory()->create([
            'role' => 'admin',
            'username' => 'admin_rep',
        ]);

        \App\Models\Booking::create([
            'ticket_code' => 'FK-202612-801',
            'customer_name' => 'A',
            'customer_wa' => '081111111111',
            'laptop_brand_series' => 'A',
            'issue_complaint' => 'A',
            'delivery_method' => 'drop_off_delivery',
            'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00',
            'status' => 'completed',
            'total_price' => 100000,
        ]);

        \App\Models\Booking::create([
            'ticket_code' => 'FK-202612-802',
            'customer_name' => 'B',
            'customer_wa' => '082222222222',
            'laptop_brand_series' => 'B',
            'issue_complaint' => 'B',
            'delivery_method' => 'drop_off_delivery',
            'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '13:00 - 16:00',
            'status' => 'cancelled',
            'total_price' => 75000,
        ]);

        $this->actingAsStaff($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Rp 100.000')
            ->assertDontSee('Rp 175.000');
    }
}
