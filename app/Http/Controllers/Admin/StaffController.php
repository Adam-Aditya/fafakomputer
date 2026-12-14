<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Audit\AuditLogger;
use App\Support\Security\PasswordPolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * [Indeks KAMI 5.16 / 6.15] Kelola akun staf (admin & teknisi).
 *
 * Setiap pegawai memakai akun & perangkat 2FA sendiri (tidak ada akun bersama),
 * sehingga audit log selalu menunjuk orang yang benar. Hanya role admin yang
 * boleh mengakses (Gate `manage-staff`).
 */
class StaffController extends Controller
{
    public const ROLES = [
        'admin' => 'Admin',
        'technician' => 'Teknisi',
    ];

    public function index(): View
    {
        $staff = User::whereIn('role', array_keys(self::ROLES))
            ->orderByRaw('deactivated_at is not null')
            ->orderByRaw("case when role = 'admin' then 0 else 1 end")
            ->orderBy('name')
            ->get();

        return view('admin.staff.index', [
            'staff' => $staff,
            'roles' => self::ROLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone_wa' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-]{6,22}$/', 'unique:users,phone_wa'],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            // Opsional: kosongkan agar sistem membuat password acak.
            'password' => ['nullable', 'string', 'confirmed', Password::defaults()],
        ], [
            ...PasswordPolicy::messages(),
            'username.unique' => 'Username ini sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'phone_wa.unique' => 'Nomor WhatsApp ini sudah terdaftar.',
            'phone_wa.regex' => 'Nomor WhatsApp hanya boleh berisi angka (boleh diawali +).',
        ]);

        $chosenByAdmin = filled($validated['password'] ?? null);
        $temporaryPassword = $chosenByAdmin ? $validated['password'] : PasswordPolicy::generateTemporary();

        $staff = new User;
        $staff->forceFill([
            'name' => $validated['name'],
            'username' => strtolower($validated['username']),
            'email' => $validated['email'],
            'phone_wa' => $validated['phone_wa'] ?? null,
            'password' => Hash::make($temporaryPassword),
            'role' => $validated['role'],
            // Password diketahui admin, jadi staf tetap wajib menggantinya saat login pertama.
            'must_change_password' => true,
        ])->saveQuietly();

        AuditLogger::log(
            'staff_created',
            "Membuat akun staf {$staff->username} (".self::ROLES[$staff->role].')',
            $staff,
            newValues: ['username' => $staff->username, 'name' => $staff->name, 'role' => $staff->role],
        );

        $redirect = redirect()->route('admin.staff.index')
            ->with('success', "Akun staf {$staff->name} ({$staff->username}) berhasil dibuat. Ia wajib mengganti password dan setup 2FA saat login pertama.");

        // Password buatan sistem ditampilkan sekali; password yang diketik admin tidak ditampilkan ulang.
        return $chosenByAdmin
            ? $redirect
            : $redirect->with('temporary_password', ['name' => $staff->name, 'username' => $staff->username, 'password' => $temporaryPassword]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $this->ensureManageable($request, $user);

        $validated = $request->validate([
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
        ]);

        if ($validated['role'] === $user->role) {
            return back();
        }

        if ($user->role === 'admin' && $this->isLastActiveAdmin($user)) {
            return back()->withErrors(['staff' => 'Harus tersisa minimal satu admin aktif.']);
        }

        $oldRole = $user->role;
        $user->forceFill(['role' => $validated['role']])->saveQuietly();

        AuditLogger::log(
            'staff_role_changed',
            "Mengubah role {$user->username}: ".self::ROLES[$oldRole].' → '.self::ROLES[$user->role],
            $user,
            ['role' => $oldRole],
            ['role' => $user->role],
        );

        return back()->with('success', "Role {$user->name} diubah menjadi ".self::ROLES[$user->role].'.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $this->ensureManageable($request, $user);

        $temporaryPassword = PasswordPolicy::generateTemporary();

        // Mengganti hash password otomatis memutus sesi aktif staf tsb (middleware auth.session).
        $user->forceFill([
            'password' => Hash::make($temporaryPassword),
            'must_change_password' => true,
            'remember_token' => null,
        ])->saveQuietly();

        AuditLogger::log('staff_password_reset', "Mereset password staf {$user->username}", $user);

        return back()
            ->with('success', "Password {$user->name} berhasil direset.")
            ->with('temporary_password', ['name' => $user->name, 'username' => $user->username, 'password' => $temporaryPassword]);
    }

    public function resetTwoFactor(Request $request, User $user): RedirectResponse
    {
        $this->ensureManageable($request, $user);

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            'remember_token' => null,
        ])->saveQuietly();

        AuditLogger::log('staff_two_factor_reset', "Mereset 2FA staf {$user->username}", $user);

        return back()->with('success', "2FA {$user->name} direset. Ia akan diminta memindai QR baru saat login berikutnya.");
    }

    public function deactivate(Request $request, User $user): RedirectResponse
    {
        $this->ensureManageable($request, $user);

        if ($user->isDeactivated()) {
            return back();
        }

        if ($user->role === 'admin' && $this->isLastActiveAdmin($user)) {
            return back()->withErrors(['staff' => 'Harus tersisa minimal satu admin aktif.']);
        }

        $user->forceFill([
            'deactivated_at' => now(),
            'remember_token' => null,
        ])->saveQuietly();

        AuditLogger::log('staff_deactivated', "Menonaktifkan akun staf {$user->username}", $user);

        return back()->with('success', "Akun {$user->name} dinonaktifkan dan tidak bisa login lagi.");
    }

    public function activate(Request $request, User $user): RedirectResponse
    {
        $this->ensureManageable($request, $user);

        if (! $user->isDeactivated()) {
            return back();
        }

        $user->forceFill(['deactivated_at' => null])->saveQuietly();

        AuditLogger::log('staff_activated', "Mengaktifkan kembali akun staf {$user->username}", $user);

        return back()->with('success', "Akun {$user->name} diaktifkan kembali.");
    }

    /**
     * Hanya akun staf lain yang boleh diubah dari menu ini, agar admin tidak
     * mengunci dirinya sendiri karena salah klik.
     */
    private function ensureManageable(Request $request, User $user): void
    {
        abort_unless($user->isStaff(), 404);
        abort_if($user->is($request->user()), 403, 'Akun Anda sendiri tidak dapat diubah dari menu Kelola Staf.');
    }

    /**
     * Selalu harus tersisa minimal satu admin aktif.
     */
    private function isLastActiveAdmin(User $user): bool
    {
        return ! User::where('role', 'admin')
            ->whereNull('deactivated_at')
            ->whereKeyNot($user->getKey())
            ->exists();
    }
}
