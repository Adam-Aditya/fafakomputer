<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Test kontrol keamanan Indeks KAMI. Setiap test mencantumkan nomor indeks.
 */
class SecurityControlsTest extends TestCase
{
    use RefreshDatabase;

    // [6.16] Lockout login setelah 5x gagal
    public function test_login_is_locked_after_five_failed_attempts(): void
    {
        $member = User::factory()->create([
            'username' => 'korban',
            'password' => 'BenarSekali#2026',
            'role' => 'customer',
        ]);

        for ($i = 1; $i <= 4; $i++) {
            $this->post(route('login.submit'), ['login' => 'korban', 'password' => 'salah'])
                ->assertSessionHasErrors('login');
        }

        // Percobaan ke-5 memicu lockout
        $this->post(route('login.submit'), ['login' => 'korban', 'password' => 'salah'])
            ->assertSessionHasErrors(['login' => 'Terlalu banyak percobaan gagal. Demi keamanan, coba lagi dalam 15 menit.']);

        // Password benar pun ditolak selama masa lockout
        $this->post(route('login.submit'), ['login' => 'korban', 'password' => 'BenarSekali#2026'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();

        $this->travel(16)->minutes();

        $this->post(route('login.submit'), ['login' => 'korban', 'password' => 'BenarSekali#2026'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($member);
    }

    // [6.16] Lockout form tracking setelah 5x tiket tidak ditemukan
    public function test_tracking_is_locked_after_five_failed_lookups(): void
    {
        for ($i = 1; $i <= 4; $i++) {
            $this->get(route('tracking.index', ['ticket_code' => "FK-000000-00{$i}", 'customer_wa' => '0800']))
                ->assertOk()
                ->assertSee('Tiket tidak ditemukan');
        }

        $this->get(route('tracking.index', ['ticket_code' => 'FK-000000-005', 'customer_wa' => '0800']))
            ->assertStatus(429)
            ->assertSee('Terlalu banyak percobaan gagal');
    }

    // [6.15] Password lemah ditolak saat registrasi
    public function test_registration_rejects_weak_passwords(): void
    {
        $base = [
            'name' => 'Uji Password',
            'username' => 'ujipass',
            'email' => 'uji@example.com',
            'phone_wa' => '081200001111',
            'privacy_consent' => '1',
        ];

        foreach (['Pendek1A', 'semuakecil123', 'SEMUABESAR123', 'TanpaAngkaSama'] as $weak) {
            $this->post(route('register.submit'), $base + ['password' => $weak, 'password_confirmation' => $weak])
                ->assertSessionHasErrors('password');
        }
        $this->assertGuest();

        $this->post(route('register.submit'), $base + ['password' => 'KuatSekali2026', 'password_confirmation' => 'KuatSekali2026'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticated();
    }

    // [6.15] Password yang pernah bocor ditolak (HIBP di-mock)
    public function test_registration_rejects_breached_password(): void
    {
        config()->set('security.password.check_breached', true);
        \Illuminate\Support\Facades\Http::fake([
            'api.pwnedpasswords.com/*' => \Illuminate\Support\Facades\Http::response(
                // suffix SHA1 dari "Password1234" (tanpa 5 karakter awal) dengan hitungan 999
                strtoupper(substr(sha1('Password1234'), 5)).':999', 200
            ),
        ]);

        $this->post(route('register.submit'), [
            'privacy_consent' => '1',
            'name' => 'Uji Bocor',
            'username' => 'ujibocor',
            'email' => 'bocor@example.com',
            'phone_wa' => '081200002222',
            'password' => 'Password1234',
            'password_confirmation' => 'Password1234',
        ])->assertSessionHasErrors(['password' => 'Password ini pernah muncul dalam kebocoran data publik. Gunakan password lain.']);
    }

    // [6.15] Admin wajib setup 2FA sebelum bisa masuk panel
    public function test_admin_must_enroll_and_pass_two_factor(): void
    {
        $admin = User::factory()->create(['username' => 'bos', 'role' => 'admin', 'password' => 'AdminKuat2026x']);

        $this->post(route('admin.login.submit'), ['login' => 'bos', 'password' => 'AdminKuat2026x'])
            ->assertRedirect(route('admin.two-factor.setup'));
        $this->assertGuest(); // password benar saja belum cukup

        $this->get(route('admin.two-factor.setup'))->assertOk()->assertSee('<svg', false);
        $secret = session(\App\Support\Security\TwoFactor::SESSION_SETUP_SECRET);

        $this->post(route('admin.two-factor.setup.confirm'), ['code' => '000000'])
            ->assertSessionHasErrors('code');
        $this->assertGuest();

        $otp = (new \PragmaRX\Google2FA\Google2FA)->getCurrentOtp($secret);
        $this->post(route('admin.two-factor.setup.confirm'), ['code' => $otp])
            ->assertRedirect(route('admin.two-factor.recovery-codes'));
        $this->assertAuthenticatedAs($admin);

        $admin->refresh();
        $this->assertTrue($admin->hasTwoFactorEnabled());
        $this->assertCount(8, $admin->two_factor_recovery_codes);
        // secret tersimpan terenkripsi di database
        $this->assertNotSame($secret, \DB::table('users')->where('id', $admin->id)->value('two_factor_secret'));

        $this->get(route('admin.dashboard'))->assertOk();
    }

    // [6.15] Login berikutnya: challenge TOTP, replay ditolak, recovery code sekali pakai
    public function test_two_factor_challenge_and_recovery_code(): void
    {
        $google2fa = new \PragmaRX\Google2FA\Google2FA;
        $secret = $google2fa->generateSecretKey(32);
        $admin = User::factory()->create(['username' => 'bos', 'role' => 'admin', 'password' => 'AdminKuat2026x']);
        $admin->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => ['AAAAA-BBBBB'],
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->post(route('admin.login.submit'), ['login' => 'bos', 'password' => 'AdminKuat2026x'])
            ->assertRedirect(route('admin.two-factor.challenge'));

        $otp = $google2fa->getCurrentOtp($secret);
        $this->post(route('admin.two-factor.challenge.verify'), ['code' => $otp])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        // Logout lalu coba pakai kode yang sama lagi (replay) -> ditolak
        $this->post(route('admin.logout'));
        $this->post(route('admin.login.submit'), ['login' => 'bos', 'password' => 'AdminKuat2026x']);
        $this->post(route('admin.two-factor.challenge.verify'), ['code' => $otp])
            ->assertSessionHasErrors('code');
        $this->assertGuest();

        // Recovery code berhasil sekali, lalu hangus
        $this->post(route('admin.two-factor.challenge.verify'), ['recovery_code' => 'aaaaa-bbbbb'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertSame([], $admin->fresh()->two_factor_recovery_codes);
    }

    // [6.15] Sesi admin tanpa tanda lulus 2FA (mis. dari cookie "Ingat saya") dipaksa login ulang
    public function test_admin_session_without_two_factor_is_logged_out(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    // [6.15] Member biasa tidak terkena 2FA
    public function test_member_login_does_not_require_two_factor(): void
    {
        $member = User::factory()->create(['username' => 'budi', 'role' => 'customer', 'password' => 'MemberKuat2026']);

        $this->post(route('login.submit'), ['login' => 'budi', 'password' => 'MemberKuat2026'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($member);
    }

    // [6.17] Sesi admin berakhir setelah idle 30 menit
    public function test_admin_session_expires_after_30_minutes_idle(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAsStaff($admin)->get(route('admin.dashboard'))->assertOk();

        $this->travel(29)->minutes();
        $this->get(route('admin.dashboard'))->assertOk();

        $this->travel(31)->minutes();
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    // [6.17] Atribut cookie session
    public function test_session_cookie_flags(): void
    {
        $this->assertTrue(config('session.http_only'));
        $this->assertSame('strict', config('session.same_site'));

        // Login menghasilkan cookie session HttpOnly + SameSite=Strict
        $member = User::factory()->create(['username' => 'cookie', 'role' => 'customer', 'password' => 'CookieKuat2026']);
        $response = $this->post(route('login.submit'), ['login' => 'cookie', 'password' => 'CookieKuat2026']);
        $cookie = collect($response->headers->getCookies())->first(fn ($c) => $c->getName() === config('session.cookie'));
        $this->assertNotNull($cookie);
        $this->assertTrue($cookie->isHttpOnly());
        $this->assertSame('strict', $cookie->getSameSite());
    }

    // [6.15 / 5.16] Technician tidak boleh kelola member, voucher, laporan, settings
    public function test_technician_is_restricted_from_admin_only_features(): void
    {
        $tech = User::factory()->create(['role' => 'technician']);
        $member = User::factory()->create(['role' => 'customer']);
        $voucher = \App\Models\Voucher::create(['code' => 'TEKNISI', 'discount_type' => 'fixed', 'discount_value' => 1000, 'used_count' => 0, 'min_purchase' => 0, 'is_active' => true]);

        $this->actingAsStaff($tech);

        // Boleh: dashboard, booking, katalog
        $this->get(route('admin.dashboard'))->assertOk()->assertDontSee(route('admin.settings.toggle-pickup'))->assertDontSee(route('admin.members.index'))->assertDontSee(route('admin.reports.index'))->assertDontSee(route('admin.staff.index'));
        $this->get(route('admin.bookings.index'))->assertOk();
        $this->get(route('admin.katalog.index'))->assertOk()->assertDontSee('TEKNISI');

        // Ditolak: member, voucher, laporan, settings
        $this->get(route('admin.members.index'))->assertForbidden();
        $this->get(route('admin.members.logs', $member))->assertForbidden();
        $this->put(route('admin.members.reset-password', $member))->assertForbidden();
        $this->delete(route('admin.members.destroy', $member))->assertForbidden();
        $this->post(route('admin.vouchers.store'), ['code' => 'X1', 'discount_type' => 'fixed', 'discount_value' => 1])->assertForbidden();
        $this->delete(route('admin.vouchers.destroy', $voucher))->assertForbidden();
        $this->get(route('admin.reports.index'))->assertForbidden();
        $this->get(route('admin.reports.export-pdf'))->assertForbidden();
        $this->post(route('admin.settings.toggle-pickup'), ['enabled' => 0])->assertForbidden();
        $this->get(route('admin.staff.index'))->assertForbidden();
        $this->post(route('admin.staff.store'), ['name' => 'X', 'username' => 'xxx', 'email' => 'x@example.com', 'role' => 'admin'])->assertForbidden();
        $this->assertDatabaseMissing('users', ['username' => 'xxx']);

        $this->assertDatabaseHas('users', ['id' => $member->id]);
        $this->assertDatabaseHas('vouchers', ['id' => $voucher->id]);
    }

    // [6.19] Security headers ada di semua halaman
    public function test_security_headers_are_present(): void
    {
        $response = $this->get(route('home'))->assertOk();

        $csp = $response->headers->get('Content-Security-Policy');
        $this->assertNotNull($csp);
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-[A-Za-z0-9+\/=]+'/", $csp);
        $this->assertStringNotContainsString("'unsafe-eval'", $csp);
        $this->assertDoesNotMatchRegularExpression("/script-src[^;]*'unsafe-inline'/", $csp);

        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'same-origin');
        $this->assertStringContainsString('camera=()', $response->headers->get('Permissions-Policy'));

        $this->get('https://localhost/')->assertHeader('Strict-Transport-Security');
    }

    // [6.19 / 6.26] Tidak ada inline event handler & semua <script> ber-nonce sesuai header
    public function test_pages_have_no_inline_handlers_and_scripts_carry_nonce(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'customer', 'name' => "O'Brien <b>"]);

        $pages = [
            [null, route('home')],
            [null, route('catalog.index')],
            [null, route('tracking.index')],
            [null, route('login')],
            [null, route('register')],
            [$admin, route('admin.dashboard')],
            [$admin, route('admin.catalog.index')],
            [$admin, route('admin.katalog.index')],
            [$admin, route('admin.bookings.index')],
            [$admin, route('admin.members.index')],
            [$admin, route('admin.reports.index')],
            [$admin, route('admin.staff.index')],
        ];

        foreach ($pages as [$user, $url]) {
            $user ? $this->actingAsStaff($user) : null;
            $response = $this->get($url)->assertOk();
            $html = $response->getContent();

            $this->assertDoesNotMatchRegularExpression('/\son(click|change|submit|input|load|error|key\w+|mouse\w+|focus|blur)\s*=/i', $html, "Inline handler di {$url}");

            preg_match("/'nonce-([^']+)'/", $response->headers->get('Content-Security-Policy'), $m);
            preg_match_all('/<script\b[^>]*>/i', $html, $tags);
            foreach ($tags[0] as $tag) {
                $this->assertStringContainsString('nonce="'.$m[1].'"', $tag, "Script tanpa nonce di {$url}: {$tag}");
            }
        }
    }

    // [6.30] Kode tiket memakai suffix acak, bukan nomor urut
    public function test_ticket_codes_are_random_and_not_sequential(): void
    {
        $codes = collect(range(1, 3))->map(function ($i) {
            $this->post(route('booking.store'), [
                'privacy_consent' => '1',
                'customer_name' => "Pelanggan {$i}",
                'customer_wa' => "08120000000{$i}",
                'laptop_brand_series' => 'ASUS',
                'delivery_method' => 'drop_off_delivery',
                'scheduled_date' => now()->addDays($i)->toDateString(),
                'scheduled_time_slot' => '09:00 - 12:00',
                'physical_condition' => 'Mulus',
                'screen_condition' => 'Normal',
                'power_status' => 'Normal',
                'privacy_consent' => '1',
            ])->assertRedirect(route('home'));

            return \App\Models\Booking::where('customer_name', "Pelanggan {$i}")->value('ticket_code');
        });

        foreach ($codes as $code) {
            $this->assertMatchesRegularExpression('/^FK-\d{6}-[2-9A-HJKMNP-Z]{8}$/', $code);
        }
        $this->assertCount(3, $codes->unique());
        $this->assertDoesNotMatchRegularExpression('/-0*[123]$/', $codes->implode(','));
    }

    // [5.29] Data pribadi disamarkan di halaman tracking publik
    public function test_tracking_page_masks_personal_data(): void
    {
        \App\Models\Booking::create([
            'ticket_code' => 'FK-202612-ABCDEFGH',
            'customer_name' => 'Budi Santoso',
            'customer_wa' => '081234567890',
            'laptop_brand_series' => 'ASUS ROG',
            'issue_complaint' => 'Mati total, hubungi istri saya 0857 1122 3344',
            'delivery_method' => 'pickup_courier',
            'pickup_address' => 'Jl. Merdeka No. 10, Kel. Sukajadi, Bandung',
            'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00',
            'status' => 'diagnosing',
            'total_price' => 0,
        ]);

        $response = $this->get(route('tracking.index', ['ticket_code' => 'FK-202612-ABCDEFGH', 'customer_wa' => '081234567890']))
            ->assertOk()
            ->assertSee('Budi S***')
            ->assertSee('0812*****890')
            ->assertSee('Jl. Merdeka ***')
            ->assertSee('0857*****344')
            ->assertDontSee('Santoso')
            ->assertDontSee('Sukajadi')
            ->assertDontSee('1122 3344');

        // Nomor WA lengkap hanya muncul di input pencarian yang diketik pengguna sendiri
        $this->assertSame(1, substr_count($response->getContent(), '081234567890'));
    }

    // [6.26] Payload XSS di nomor WA ditolak validasi
    public function test_booking_rejects_script_payload_in_phone_field(): void
    {
        $this->post(route('booking.store'), [
            'privacy_consent' => '1',
            'customer_name' => 'Penyerang',
            'customer_wa' => "');alert(1);//",
            'laptop_brand_series' => 'ASUS',
            'delivery_method' => 'drop_off_delivery',
            'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00',
            'physical_condition' => 'Mulus',
            'screen_condition' => 'Normal',
            'power_status' => 'Normal',
            'privacy_consent' => '1',
        ])->assertSessionHasErrors('customer_wa');
    }

    // [6.26] Data dari server tidak pernah masuk konteks JavaScript mentah
    public function test_server_data_is_escaped_in_html_and_js_contexts(): void
    {
        $payload = '"><img src=x onerror=alert(1)>\');alert(2);//';
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'customer', 'name' => $payload]);
        \App\Models\Booking::create([
            'ticket_code' => 'FK-202612-XSSXSSXS',
            'customer_name' => $payload,
            'customer_wa' => '081200000000',
            'laptop_brand_series' => $payload,
            'issue_complaint' => $payload,
            'delivery_method' => 'drop_off_delivery',
            'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00',
            'status' => 'pending',
            'total_price' => 0,
        ]);

        foreach ([route('admin.members.index'), route('admin.bookings.index'), route('admin.dashboard')] as $url) {
            $html = $this->actingAsStaff($admin)->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsString('<img src=x', $html, $url);
            $this->assertStringNotContainsString("');alert(2)", $html, $url);
        }
    }

    // [6.26] Halaman error custom tanpa detail teknis
    public function test_error_pages_do_not_leak_technical_details(): void
    {
        config(['app.debug' => false]);
        \Illuminate\Support\Facades\Route::get('/_uji-error', fn () => throw new \RuntimeException('SQLSTATE secret DB_PASSWORD=hunter2'));

        $this->get('/_uji-error')
            ->assertStatus(500)
            ->assertSee('Terjadi Gangguan')
            ->assertDontSee('SQLSTATE')
            ->assertDontSee('hunter2')
            ->assertDontSee('RuntimeException')
            ->assertDontSee('vendor/laravel');

        $this->get('/halaman-yang-tidak-ada')->assertStatus(404)->assertSee('Halaman Tidak Ditemukan');

        $member = User::factory()->create(['role' => 'customer']);
        $this->actingAs($member)->get(route('admin.dashboard'))->assertForbidden()->assertSee('Akses Ditolak');
    }

    // [6.9–6.11] Login berhasil/gagal, logout, lockout tercatat (tanpa password)
    public function test_authentication_events_are_audited(): void
    {
        $member = User::factory()->create(['username' => 'audit', 'role' => 'customer', 'password' => 'AuditKuat2026']);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])
            ->post(route('login.submit'), ['login' => 'audit', 'password' => 'RahasiaSalah123']);
        $this->post(route('login.submit'), ['login' => 'audit', 'password' => 'AuditKuat2026']);
        $this->post(route('logout'));

        $this->assertDatabaseHas('audit_logs', ['event' => 'login_failed', 'ip_address' => '203.0.113.7']);
        $this->assertDatabaseHas('audit_logs', ['event' => 'login_success', 'user_id' => $member->id]);
        $this->assertDatabaseHas('audit_logs', ['event' => 'logout', 'user_id' => $member->id]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.submit'), ['login' => 'audit', 'password' => 'salah']);
        }
        $this->assertDatabaseHas('audit_logs', ['event' => 'lockout']);

        $this->assertSame(0, \App\Models\AuditLog::query()
            ->where('description', 'like', '%RahasiaSalah123%')
            ->orWhere('new_values', 'like', '%RahasiaSalah123%')->count());
    }

    // [6.9–6.11] Create/update/delete oleh admin tercatat: siapa, apa, kapan, IP; nilai sensitif disamarkan
    public function test_admin_changes_are_audited(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'bos']);
        $member = User::factory()->create(['role' => 'customer']);

        $this->actingAsStaff($admin)->withServerVariables(['REMOTE_ADDR' => '198.51.100.9'])
            ->post(route('admin.vouchers.store'), ['code' => 'AUDIT10', 'discount_type' => 'fixed', 'discount_value' => 10000]);
        $voucher = \App\Models\Voucher::where('code', 'AUDIT10')->firstOrFail();
        $this->delete(route('admin.vouchers.destroy', $voucher));
        $this->put(route('admin.members.reset-password', $member));

        $created = \App\Models\AuditLog::where('event', 'created')->where('auditable_type', 'Voucher')->firstOrFail();
        $this->assertSame($admin->id, $created->user_id);
        $this->assertSame('admin', $created->user_role);
        $this->assertSame('198.51.100.9', $created->ip_address);
        $this->assertSame('AUDIT10', $created->new_values['code']);
        $this->assertNotNull($created->created_at);

        $this->assertDatabaseHas('audit_logs', ['event' => 'deleted', 'auditable_type' => 'Voucher', 'auditable_id' => $voucher->id]);

        $reset = \App\Models\AuditLog::where('event', 'updated')->where('auditable_type', 'User')->where('auditable_id', $member->id)->firstOrFail();
        $this->assertSame('[disamarkan]', $reset->new_values['password']);
        $this->assertSame('[disamarkan]', $reset->old_values['password']);

        // Log tidak bisa diubah/dihapus lewat aplikasi
        $this->expectException(\LogicException::class);
        $reset->update(['description' => 'diubah']);
    }

    // Booking oleh tamu tidak dicatat sebagai aksi admin
    public function test_guest_actions_are_not_logged_as_admin_changes(): void
    {
        $this->post(route('booking.store'), [
            'privacy_consent' => '1',
            'customer_name' => 'Tamu', 'customer_wa' => '081211110000', 'laptop_brand_series' => 'ASUS',
            'delivery_method' => 'drop_off_delivery', 'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00', 'physical_condition' => 'Mulus',
            'screen_condition' => 'Normal', 'power_status' => 'Normal', 'privacy_consent' => '1',
        ]);
        $this->assertDatabaseMissing('audit_logs', ['event' => 'created', 'auditable_type' => 'Booking']);
    }

    // [6.10] Admin bisa melihat & memfilter audit log; teknisi tidak
    public function test_admin_can_view_and_filter_audit_logs(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'bos']);
        $tech = User::factory()->create(['role' => 'technician']);
        \App\Support\Audit\AuditLogger::log('login_failed', 'Login gagal: penyusup', actor: null);
        \App\Support\Audit\AuditLogger::log('login_success', 'Login berhasil: bos', $admin, actor: $admin);

        $this->actingAsStaff($admin)->get(route('admin.audit-logs.index'))
            ->assertOk()->assertSee('penyusup')->assertSee('Login berhasil: bos');

        $this->get(route('admin.audit-logs.index', ['event' => 'login_failed']))
            ->assertOk()->assertSee('penyusup')->assertDontSee('Login berhasil: bos');

        $this->get(route('admin.audit-logs.index', ['role' => 'admin', 'q' => 'bos']))
            ->assertOk()->assertSee('Login berhasil: bos')->assertDontSee('penyusup');

        $this->actingAsStaff($tech)->get(route('admin.audit-logs.index'))->assertForbidden();
    }

    // [5.14 / 7.10] Persetujuan privasi wajib & tercatat; halaman kebijakan tersedia
    public function test_privacy_consent_is_required_and_recorded(): void
    {
        $this->get(route('privacy.policy'))->assertOk()->assertSee('Kebijakan Privasi')->assertSee('UU PDP');
        $this->get(route('home'))->assertSee('name="privacy_consent"', false)->assertSee(route('privacy.policy'));
        $this->get(route('register'))->assertSee('name="privacy_consent"', false);

        $booking = [
            'customer_name' => 'Tanpa Setuju', 'customer_wa' => '081233330000', 'laptop_brand_series' => 'ASUS',
            'delivery_method' => 'drop_off_delivery', 'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00', 'physical_condition' => 'Mulus',
            'screen_condition' => 'Normal', 'power_status' => 'Normal',
        ];
        $this->post(route('booking.store'), $booking)->assertSessionHasErrors('privacy_consent');
        $this->assertDatabaseMissing('bookings', ['customer_name' => 'Tanpa Setuju']);

        $this->post(route('booking.store'), $booking + ['privacy_consent' => '1'])->assertRedirect(route('home'));
        $saved = \App\Models\Booking::where('customer_name', 'Tanpa Setuju')->firstOrFail();
        $this->assertNotNull($saved->privacy_consent_at);
        $this->assertSame(config('security.privacy.policy_version'), $saved->privacy_policy_version);

        $register = ['name' => 'R', 'username' => 'rrr', 'email' => 'r@example.com', 'phone_wa' => '081244440000', 'password' => 'Registrasi2026', 'password_confirmation' => 'Registrasi2026'];
        $this->post(route('register.submit'), $register)->assertSessionHasErrors('privacy_consent');
        $this->post(route('register.submit'), $register + ['privacy_consent' => '1'])->assertRedirect(route('home'));
        $this->assertNotNull(User::where('username', 'rrr')->value('privacy_consent_at'));
    }

    // [7.11–7.14] Member bisa lihat, ubah, dan hapus akun + data
    public function test_member_can_view_update_and_delete_own_data(): void
    {
        $member = User::factory()->create(['role' => 'customer', 'username' => 'pemilik', 'phone_wa' => '081200009999', 'password' => 'PemilikData2026']);
        $other = User::factory()->create(['role' => 'customer', 'email' => 'lain@example.com']);
        $booking = \App\Models\Booking::create([
            'ticket_code' => 'FK-202612-OWNERAAA', 'user_id' => $member->id, 'customer_name' => 'Nama Asli Pemilik',
            'customer_wa' => '081200009999', 'laptop_brand_series' => 'Lenovo', 'issue_complaint' => 'Kipas berisik, rumah di Jl. Rahasia 5',
            'delivery_method' => 'pickup_courier', 'pickup_address' => 'Jl. Rahasia 5', 'scheduled_date' => now()->toDateString(),
            'scheduled_time_slot' => '09:00 - 12:00', 'status' => 'completed', 'total_price' => 75000,
            'initial_condition_notes' => ['physical_condition' => 'Mulus', 'customer_notes' => 'telpon istri 0857'],
        ]);
        \App\Models\LoyaltyLog::create(['user_id' => $member->id, 'booking_id' => $booking->id, 'type' => 'earn', 'stamps_delta' => 1, 'description' => 'Stamp']);

        $this->actingAs($member);

        // Lihat
        $this->get(route('account.show'))->assertOk()->assertSee('FK-202612-OWNERAAA')->assertSee('081200009999');

        // Ubah (email milik orang lain ditolak)
        $this->put(route('account.update'), ['name' => 'Nama Baru', 'email' => 'lain@example.com', 'phone_wa' => '081200009999'])
            ->assertSessionHasErrors('email');
        $this->put(route('account.update'), ['name' => 'Nama Baru', 'email' => 'baru@example.com', 'phone_wa' => '081200008888'])
            ->assertRedirect(route('account.show'));
        $this->assertDatabaseHas('users', ['id' => $member->id, 'name' => 'Nama Baru', 'email' => 'baru@example.com']);

        // Fitur unduh JSON sengaja tidak tersedia (salinan data atas permintaan)
        $this->get('/akun/unduh-data')->assertNotFound();
        $this->get(route('account.show'))->assertDontSee('Unduh JSON');

        // Hapus: wajib password + ketik HAPUS
        $this->delete(route('account.destroy'), ['current_password' => 'salah', 'confirmation' => 'HAPUS'])->assertSessionHasErrors('current_password');
        $this->delete(route('account.destroy'), ['current_password' => 'PemilikData2026', 'confirmation' => 'hapus'])->assertSessionHasErrors('confirmation');
        $this->delete(route('account.destroy'), ['current_password' => 'PemilikData2026', 'confirmation' => 'HAPUS'])->assertRedirect(route('home'));

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $member->id]);
        $this->assertDatabaseMissing('loyalty_logs', ['user_id' => $member->id]);
        $this->assertDatabaseHas('users', ['id' => $other->id]);

        $booking->refresh();
        $this->assertNull($booking->user_id);
        $this->assertSame('Anonim', $booking->customer_name);
        $this->assertNull($booking->pickup_address);
        $this->assertSame('[dianonimkan]', $booking->issue_complaint);
        $this->assertArrayNotHasKey('customer_notes', $booking->initial_condition_notes);
        $this->assertSame('75000.00', $booking->total_price); // data transaksi dipertahankan
        $this->assertNotNull($booking->anonymized_at);
        $this->assertDatabaseHas('audit_logs', ['event' => 'account_deleted']);
    }

    // Akun staf tidak bisa hapus diri lewat halaman member
    public function test_staff_cannot_self_delete_via_account_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'AdminKuat2026x']);
        $this->actingAsStaff($admin)->delete(route('account.destroy'), ['current_password' => 'AdminKuat2026x', 'confirmation' => 'HAPUS'])
            ->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    // [7.15] Retensi: booking lama dianonimkan, yang baru tidak; dijadwalkan
    public function test_retention_command_anonymizes_old_bookings(): void
    {
        $make = fn (string $code, $updatedAt) => tap(\App\Models\Booking::create([
            'ticket_code' => $code, 'customer_name' => "Nama {$code}", 'customer_wa' => '081200000001',
            'laptop_brand_series' => 'ASUS', 'issue_complaint' => 'Keluhan', 'delivery_method' => 'pickup_courier',
            'pickup_address' => 'Jl. Lama', 'scheduled_date' => now()->toDateString(), 'scheduled_time_slot' => '09:00 - 12:00',
            'status' => 'completed', 'total_price' => 50000,
        ]), fn ($b) => \Illuminate\Support\Facades\DB::table('bookings')->where('id', $b->id)->update(['updated_at' => $updatedAt]));

        $old = $make('FK-OLD', now()->subMonths(25));
        $recent = $make('FK-NEW', now()->subMonths(3));

        $this->artisan('privacy:purge-bookings', ['--dry-run' => true])->assertSuccessful();
        $this->assertSame('Nama FK-OLD', $old->fresh()->customer_name);

        $this->artisan('privacy:purge-bookings', ['--months' => 24])->assertSuccessful();
        $this->assertSame('Anonim', $old->fresh()->customer_name);
        $this->assertNull($old->fresh()->pickup_address);
        $this->assertSame('Nama FK-NEW', $recent->fresh()->customer_name);
        $this->assertDatabaseHas('audit_logs', ['event' => 'retention_purge']);

        $events = collect(app(\Illuminate\Console\Scheduling\Schedule::class)->events())->map->command->implode(' ');
        $this->assertStringContainsString('privacy:purge-bookings', $events);
        $this->assertStringContainsString('audit:prune', $events);
    }

    // [7.15] Endpoint cron hanya bisa dipanggil dengan secret
    public function test_cron_endpoint_requires_secret(): void
    {
        config(['services.cron.secret' => 'rahasia-cron-panjang']);

        $this->get(route('cron.retention'))->assertNotFound();
        $this->get(route('cron.retention'), ['Authorization' => 'Bearer salah'])->assertNotFound();
        $this->get(route('cron.retention'), ['Authorization' => 'Bearer rahasia-cron-panjang'])->assertOk()->assertJsonStructure(['bookings', 'audit_logs']);
    }

    // [6.15 / 6.31] Password bawaan yang bocor di riwayat git dinonaktifkan oleh migration
    public function test_known_leaked_default_passwords_are_invalidated(): void
    {
        $leakedMember = User::factory()->create(['role' => 'customer', 'username' => 'lama', 'password' => '123456']);
        $leakedAdmin = User::factory()->create(['role' => 'admin', 'username' => 'adminlama', 'password' => 'password']);
        $safe = User::factory()->create(['role' => 'customer', 'username' => 'aman', 'password' => 'AmanSekali2026']);

        (require database_path('migrations/2026_12_14_000001_disable_default_admin_password.php'))->up();
        (require database_path('migrations/2026_12_14_000006_invalidate_known_default_passwords.php'))->up();

        $this->post(route('login.submit'), ['login' => 'lama', 'password' => '123456'])->assertSessionHasErrors('login');
        $this->post(route('admin.login.submit'), ['login' => 'adminlama', 'password' => 'password'])->assertSessionHasErrors('login');
        $this->assertTrue((bool) $leakedMember->fresh()->must_change_password);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('AmanSekali2026', $safe->fresh()->password));
    }
}
