<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Support\Security\TwoFactor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * [Indeks KAMI 5.16 / 6.15 / 6.9–6.11] Menu Kelola Staf.
 */
class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(array $attrs = []): User
    {
        return User::factory()->create(['role' => 'admin', 'username' => 'bos'] + $attrs);
    }

    public function test_admin_sees_staff_list_but_not_customers(): void
    {
        $admin = $this->admin();
        User::factory()->create(['role' => 'technician', 'name' => 'Budi Teknisi']);
        User::factory()->create(['role' => 'customer', 'name' => 'Pelanggan Biasa']);

        $this->actingAsStaff($admin)
            ->get(route('admin.staff.index'))
            ->assertOk()
            ->assertSee('Budi Teknisi')
            ->assertSee('(akun Anda)')
            ->assertDontSee('Pelanggan Biasa');
    }

    public function test_admin_creates_staff_with_one_time_temporary_password(): void
    {
        $admin = $this->admin();

        $response = $this->actingAsStaff($admin)->post(route('admin.staff.store'), [
            'name' => 'Budi Santoso',
            'username' => 'Budi',
            'email' => 'budi@example.com',
            'phone_wa' => '081234567890',
            'role' => 'technician',
        ]);

        $response->assertRedirect(route('admin.staff.index'));
        $temporary = session('temporary_password.password');

        $budi = User::where('username', 'budi')->firstOrFail();
        $this->assertSame('technician', $budi->role);
        $this->assertTrue($budi->must_change_password);
        $this->assertFalse($budi->hasTwoFactorEnabled());
        $this->assertTrue(Hash::check($temporary, $budi->password));
        $this->assertMatchesRegularExpression('/[a-z]/', $temporary);
        $this->assertMatchesRegularExpression('/[A-Z]/', $temporary);
        $this->assertMatchesRegularExpression('/\d/', $temporary);

        $log = AuditLog::where('event', 'staff_created')->firstOrFail();
        $this->assertSame($admin->id, $log->user_id);
        $this->assertSame($budi->id, $log->auditable_id);
        $this->assertStringNotContainsString($temporary, json_encode($log->toArray()));

        // Login pertama: wajib setup 2FA di perangkat sendiri.
        $this->post('/admin/logout');
        $this->post(route('admin.login.submit'), ['login' => 'budi', 'password' => $temporary])
            ->assertRedirect(route('admin.two-factor.setup'));
    }

    public function test_new_staff_first_login_flow_setup_2fa_then_change_password(): void
    {
        $admin = $this->admin();
        $this->actingAsStaff($admin)->post(route('admin.staff.store'), [
            'name' => 'Rina', 'username' => 'rina', 'email' => 'rina@example.com', 'role' => 'admin',
        ]);
        $temporary = session('temporary_password.password');
        $this->post('/admin/logout');
        $this->flushSession();

        // 1. Login dengan password sementara → setup 2FA di HP sendiri
        $this->post(route('admin.login.submit'), ['login' => 'rina', 'password' => $temporary])
            ->assertRedirect(route('admin.two-factor.setup'));
        $this->get(route('admin.two-factor.setup'))->assertOk();
        $otp = (new \PragmaRX\Google2FA\Google2FA)->getCurrentOtp(session(TwoFactor::SESSION_SETUP_SECRET));
        $this->post(route('admin.two-factor.setup.confirm'), ['code' => $otp])
            ->assertRedirect(route('admin.two-factor.recovery-codes'));

        // 2. Recovery code tetap bisa dilihat walau password belum diganti
        $this->get(route('admin.two-factor.recovery-codes'))->assertOk();

        // 3. Halaman lain dibelokkan ke ganti password
        $this->get(route('admin.dashboard'))->assertRedirect(route('account.password.edit'));
        $this->put(route('account.password.update'), [
            'current_password' => $temporary,
            'password' => 'RinaPunyaPassword2026',
            'password_confirmation' => 'RinaPunyaPassword2026',
        ])->assertRedirect();

        // 4. Setelah ganti password, sesi tetap berlaku (tidak ikut terputus) dan dashboard terbuka
        $this->get(route('admin.dashboard'))->assertOk();
        $this->assertAuthenticatedAs(User::where('username', 'rina')->first());
        $this->assertFalse(User::where('username', 'rina')->first()->must_change_password);
    }

    public function test_admin_can_set_staff_password_which_must_still_be_changed(): void
    {
        $admin = $this->admin();
        $base = ['name' => 'Dodi', 'username' => 'dodi', 'email' => 'dodi@example.com', 'role' => 'technician'];

        // Password lemah & konfirmasi tidak cocok ditolak
        $this->actingAsStaff($admin)->post(route('admin.staff.store'), $base + ['password' => 'dodi123', 'password_confirmation' => 'dodi123'])
            ->assertSessionHasErrors('password');
        $this->actingAsStaff($admin)->post(route('admin.staff.store'), $base + ['password' => 'DodiTeknisi2026', 'password_confirmation' => 'DodiTeknisi2027'])
            ->assertSessionHasErrors(['password' => 'Konfirmasi password tidak cocok.']);
        $this->assertDatabaseMissing('users', ['username' => 'dodi']);

        // Password yang memenuhi kebijakan dipakai apa adanya dan tidak ditampilkan ulang
        $this->actingAsStaff($admin)->post(route('admin.staff.store'), $base + ['password' => 'DodiTeknisi2026', 'password_confirmation' => 'DodiTeknisi2026'])
            ->assertRedirect(route('admin.staff.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionMissing('temporary_password');

        $dodi = User::where('username', 'dodi')->firstOrFail();
        $this->assertTrue(Hash::check('DodiTeknisi2026', $dodi->password));
        $this->assertTrue($dodi->must_change_password);
        $this->assertStringNotContainsString('DodiTeknisi2026', json_encode(AuditLog::all()->toArray()));

        $this->post('/admin/logout');
        $this->post(route('admin.login.submit'), ['login' => 'dodi', 'password' => 'DodiTeknisi2026'])
            ->assertRedirect(route('admin.two-factor.setup'));
    }

    public function test_store_validates_role_and_uniqueness(): void
    {
        $admin = $this->admin();

        $this->actingAsStaff($admin)
            ->post(route('admin.staff.store'), ['name' => 'X', 'username' => 'bos', 'email' => 'bukan-email', 'role' => 'customer'])
            ->assertSessionHasErrors(['username', 'email', 'role']);

        $this->assertSame(1, User::count());
    }

    public function test_reset_two_factor_forces_new_enrollment(): void
    {
        $admin = $this->admin();
        $tech = User::factory()->create(['role' => 'technician', 'username' => 'sari', 'password' => 'RahasiaSari#2026']);
        $tech->forceFill([
            'two_factor_secret' => app(TwoFactor::class)->generateSecret(),
            'two_factor_recovery_codes' => ['AAAAA-BBBBB'],
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->actingAsStaff($admin)
            ->put(route('admin.staff.reset-two-factor', $tech))
            ->assertRedirect();

        $tech->refresh();
        $this->assertFalse($tech->hasTwoFactorEnabled());
        $this->assertNull($tech->two_factor_recovery_codes);
        $this->assertDatabaseHas('audit_logs', ['event' => 'staff_two_factor_reset', 'auditable_id' => $tech->id, 'user_id' => $admin->id]);

        $this->post('/admin/logout');
        $this->post(route('admin.login.submit'), ['login' => 'sari', 'password' => 'RahasiaSari#2026'])
            ->assertRedirect(route('admin.two-factor.setup'));
    }

    public function test_reset_password_ends_existing_staff_session(): void
    {
        $admin = $this->admin();
        $tech = User::factory()->create(['role' => 'technician']);

        // Sesi teknisi yang sedang aktif
        $this->actingAsStaff($tech)->get(route('admin.dashboard'))->assertOk();
        $techSession = session()->all();

        $this->actingAsStaff($admin)->put(route('admin.staff.reset-password', $tech))->assertRedirect();
        $tech->refresh();
        $this->assertTrue($tech->must_change_password);
        $this->assertNotNull(session('temporary_password.password'));
        $this->assertDatabaseHas('audit_logs', ['event' => 'staff_password_reset', 'auditable_id' => $tech->id]);

        // Sesi lama (hash password lama) langsung tidak berlaku lagi
        $this->flushSession();
        $this->actingAs($tech)->withSession($techSession)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_deactivated_staff_cannot_login_and_active_session_is_cut(): void
    {
        $admin = $this->admin();
        $tech = User::factory()->create(['role' => 'technician', 'username' => 'rudi', 'password' => 'RahasiaRudi#2026']);

        $this->actingAsStaff($admin)->put(route('admin.staff.deactivate', $tech))->assertRedirect();
        $this->assertNotNull($tech->fresh()->deactivated_at);
        $this->assertDatabaseHas('audit_logs', ['event' => 'staff_deactivated', 'auditable_id' => $tech->id]);

        // Sesi yang sedang berjalan diputus
        $this->actingAsStaff($tech->fresh())
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
        $this->assertGuest();

        // Login baru ditolak walau password benar, dan tercatat di audit log
        $this->post(route('admin.login.submit'), ['login' => 'rudi', 'password' => 'RahasiaRudi#2026'])
            ->assertSessionHasErrors(['login' => 'Akun ini sudah dinonaktifkan. Hubungi admin fafakomputer.']);
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', ['event' => 'login_failed', 'auditable_id' => $tech->id]);

        // Akun tidak dihapus; dapat diaktifkan kembali
        $this->actingAsStaff($admin)->put(route('admin.staff.activate', $tech))->assertRedirect();
        $this->assertNull($tech->fresh()->deactivated_at);
        $this->post('/admin/logout');
        $this->post(route('admin.login.submit'), ['login' => 'rudi', 'password' => 'RahasiaRudi#2026'])
            ->assertRedirect(route('admin.two-factor.setup'));
    }

    public function test_admin_cannot_modify_own_account_from_staff_menu(): void
    {
        $admin = $this->admin();
        $this->actingAsStaff($admin);

        $this->put(route('admin.staff.deactivate', $admin))->assertForbidden();
        $this->put(route('admin.staff.reset-two-factor', $admin))->assertForbidden();
        $this->put(route('admin.staff.reset-password', $admin))->assertForbidden();
        $this->put(route('admin.staff.role', $admin), ['role' => 'technician'])->assertForbidden();

        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertNull($admin->fresh()->deactivated_at);
    }

    public function test_admin_can_change_role_and_deactivate_other_admin(): void
    {
        $admin = $this->admin();
        $other = User::factory()->create(['role' => 'admin']);

        $this->actingAsStaff($admin)->put(route('admin.staff.role', $other), ['role' => 'technician'])->assertRedirect();
        $this->assertSame('technician', $other->fresh()->role);
        $this->assertDatabaseHas('audit_logs', ['event' => 'staff_role_changed', 'auditable_id' => $other->id, 'user_id' => $admin->id]);

        $this->actingAsStaff($admin)->put(route('admin.staff.role', $other), ['role' => 'admin'])->assertRedirect();
        $this->actingAsStaff($admin)->put(route('admin.staff.deactivate', $other))->assertRedirect();
        $this->assertNotNull($other->fresh()->deactivated_at);

        // Pelaku sendiri tetap admin aktif, jadi panel tidak pernah kehilangan admin.
        $this->assertSame(1, User::where('role', 'admin')->whereNull('deactivated_at')->count());

        // Role selain admin/teknisi ditolak
        $this->actingAsStaff($admin)->put(route('admin.staff.role', $other), ['role' => 'customer'])->assertSessionHasErrors('role');
    }

    public function test_staff_menu_cannot_target_customer_accounts(): void
    {
        $admin = $this->admin();
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAsStaff($admin)->put(route('admin.staff.deactivate', $customer))->assertNotFound();
        $this->actingAsStaff($admin)->put(route('admin.staff.role', $customer), ['role' => 'admin'])->assertNotFound();
        $this->assertSame('customer', $customer->fresh()->role);
    }
}
