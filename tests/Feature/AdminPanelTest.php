<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\CatalogItem;
use App\Models\LoyaltyLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('admin.login'));
    }

    public function test_customer_cannot_access_admin_panel(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($customer)->get('/admin');

        $response->assertForbidden();
    }

    public function test_admin_can_view_dashboard_and_all_admin_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard Admin');
        $this->actingAs($admin)->get(route('admin.catalog.index'))->assertOk()->assertSee('Layanan Treatment');
        $this->actingAs($admin)->get(route('admin.katalog.index'))->assertOk()->assertSee('Katalog');
        $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk()->assertSee('Kelola Booking Servis');
        $this->actingAs($admin)->get(route('admin.members.index'))->assertOk()->assertSee('Member &amp; Loyalty 10x', false);
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk()->assertSee('Laporan Dinamis');
    }

    public function test_admin_can_create_update_and_delete_catalog_item(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.catalog.store'), [
            'category' => 'sparepart',
            'name' => 'NVMe SSD 1TB Gen4',
            'badge_label' => 'Performa Ekstrem',
            'description' => 'SSD NVMe Gen 4 kecepatan tinggi.',
            'price_min' => 1500000,
            'warranty_days' => 365,
            'stock' => 5,
            'is_active' => 1,
        ])->assertRedirect(route('admin.katalog.index'));

        $item = CatalogItem::where('name', 'NVMe SSD 1TB Gen4')->firstOrFail();
        $this->assertEquals(5, $item->stock);

        $this->actingAs($admin)->put(route('admin.catalog.update', $item), [
            'category' => 'sparepart',
            'name' => 'NVMe SSD 1TB Gen4 Pro',
            'description' => 'Updated desc',
            'price_min' => 1600000,
            'warranty_days' => 365,
            'stock' => 8,
            'is_active' => 1,
        ])->assertRedirect(route('admin.katalog.index'));

        $this->assertDatabaseHas('catalog_items', [
            'id' => $item->id,
            'name' => 'NVMe SSD 1TB Gen4 Pro',
            'stock' => 8,
        ]);

        $this->actingAs($admin)->delete(route('admin.catalog.destroy', $item))
            ->assertRedirect(route('admin.katalog.index'));

        $this->assertDatabaseMissing('catalog_items', ['id' => $item->id]);
    }

    public function test_completing_member_booking_triggers_loyalty_service_and_converts_at_10(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create([
            'role' => 'customer',
            'service_stamp_count' => 9,
            'free_service_voucher' => 0,
            'member_tier' => 'Basic Tier',
        ]);

        $booking = Booking::create([
            'ticket_code' => 'FK-202611-001',
            'user_id' => $member->id,
            'customer_name' => $member->name,
            'customer_wa' => '081234567899',
            'laptop_brand_series' => 'ASUS ROG Zephyrus G14',
            'issue_complaint' => 'Overheat saat gaming',
            'delivery_method' => 'pickup_courier',
            'pickup_address' => 'Jl. Sudirman No. 1',
            'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00',
            'status' => 'in_progress',
            'total_price' => 350000,
        ]);

        $this->actingAs($admin)->put(route('admin.bookings.update', $booking), [
            'status' => 'completed',
            'temp_before_celsius' => 92,
            'temp_after_celsius' => 74,
        ])->assertRedirect(route('admin.bookings.index'));

        $member->refresh();
        $booking->refresh();

        $this->assertEquals('completed', $booking->status);
        $this->assertEquals('92°C -> 74°C (-18°C)', $booking->final_temp_drop);
        $this->assertEquals(0, $member->service_stamp_count);
        $this->assertEquals(1, $member->free_service_voucher);
        $this->assertEquals('Pro Gamer', $member->member_tier);
        $this->assertEquals(2, LoyaltyLog::where('user_id', $member->id)->count());
    }

    public function test_admin_can_export_filtered_report_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.reports.export-pdf', [
            'status' => 'completed',
            'delivery_method' => 'pickup_courier',
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_member_can_login_and_see_initials_avatar_on_home(): void
    {
        $member = User::factory()->create([
            'name' => 'Budi Santoso',
            'username' => 'budisantoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $response = $this->post(route('login.submit'), [
            'login' => 'budisantoso',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($member);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('BS')
            ->assertDontSee('>Login<', false);
    }

    public function test_guest_can_register_new_member_account(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Andi Pratama',
            'username' => 'andipratama',
            'email' => 'andi@example.com',
            'phone_wa' => '081299887766',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', [
            'username' => 'andipratama',
            'email' => 'andi@example.com',
            'phone_wa' => '081299887766',
            'role' => 'customer',
        ]);
        $this->assertAuthenticated();
    }

    public function test_customer_can_submit_repair_booking_with_or_without_notes(): void
    {
        $response = $this->post(route('booking.store'), [
            'customer_name' => 'Siti Aminah',
            'customer_wa' => '081355667788',
            'laptop_brand_series' => 'Lenovo Legion 5',
            'delivery_method' => 'drop_off_delivery',
            'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '13:00 - 16:00',
            'physical_condition' => 'Mulus',
            'screen_condition' => 'Normal',
            'power_status' => 'Overheat / Throttling',
            'accessories' => ['Charger Original'],
            'customer_notes' => '',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('booking_success');

        $this->assertDatabaseHas('bookings', [
            'customer_name' => 'Siti Aminah',
            'laptop_brand_series' => 'Lenovo Legion 5',
            'issue_complaint' => 'Fisik: Mulus | Layar: Normal | Status: Overheat / Throttling',
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_delete_member(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'customer', 'name' => 'Member Hapus']);

        $this->actingAs($admin)
            ->delete(route('admin.members.destroy', $member))
            ->assertRedirect(route('admin.members.index'));

        $this->assertDatabaseMissing('users', ['id' => $member->id]);
    }

    public function test_logged_in_member_can_view_their_repair_progress_on_tracking_page(): void
    {
        $member = User::factory()->create(['role' => 'customer', 'name' => 'Rizky Member']);
        Booking::create([
            'ticket_code' => 'FK-202611-777',
            'user_id' => $member->id,
            'customer_name' => $member->name,
            'customer_wa' => '081234567000',
            'laptop_brand_series' => 'MacBook Pro M2',
            'issue_complaint' => 'Overheat saat render',
            'delivery_method' => 'pickup_courier',
            'pickup_address' => 'Jl. Merdeka',
            'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00',
            'status' => 'in_progress',
            'temp_before_celsius' => 95,
            'temp_after_celsius' => 76,
            'total_price' => 100000,
        ]);

        $this->actingAs($member)
            ->get(route('tracking.index'))
            ->assertOk()
            ->assertSee('FK-202611-777')
            ->assertSee('MacBook Pro M2')
            ->assertSee('95.00°C');
    }

    public function test_public_catalog_page_and_admin_notification_dot(): void
    {
        CatalogItem::create([
            'category' => 'sparepart',
            'name' => 'Baterai Original ASUS ROG',
            'slug' => 'baterai-original-asus-rog',
            'description' => 'Baterai OEM bergaransi resmi',
            'price_min' => 890000,
            'warranty_days' => 180,
            'stock' => 4,
            'is_active' => true,
        ]);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('Katalog Layanan &amp; Sparepart Teruji', false)
            ->assertSee('Baterai Original ASUS ROG');

        $admin = User::factory()->create(['role' => 'admin']);

        // Tanpa booking pending: tidak ada titik merah
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('id="admin-notif-dot"', false);

        // Ada booking pending: titik merah muncul
        Booking::create([
            'ticket_code' => 'FK-202611-888',
            'customer_name' => 'Test Notif',
            'customer_wa' => '081234567890',
            'laptop_brand_series' => 'ThinkPad X1',
            'issue_complaint' => 'Overheat',
            'delivery_method' => 'drop_off_delivery',
            'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00',
            'status' => 'pending',
            'total_price' => 100000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('id="admin-notif-dot"', false)
            ->assertSee('FK-202611-888');
    }
}
