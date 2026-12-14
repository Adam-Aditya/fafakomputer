<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Support\Audit\AuditLogger;
use App\Support\Security\PasswordPolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * [Indeks KAMI 6.15] Ganti password oleh pemilik akun (termasuk wajib ganti
 * setelah reset oleh admin).
 */
class PasswordController extends Controller
{
    public function edit(Request $request): View
    {
        return view('account.password', [
            'forced' => (bool) $request->user()->must_change_password,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => [...PasswordPolicy::rules(), 'different:current_password'],
        ], [
            'current_password.current_password' => 'Password saat ini salah.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
            ...PasswordPolicy::messages(),
        ]);

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
            'password_changed_at' => now(),
        ])->save();

        AuditLogger::log('password_changed', "Password diganti oleh pemilik akun: {$user->username}", $user, actor: $user);

        // Putus sesi lain (cookie "Ingat saya" di perangkat lain ikut tidak berlaku).
        Auth::logoutOtherDevices($validated['password']);
        $request->session()->regenerate();

        $target = $user->isStaff() ? route('admin.dashboard') : route('home');

        return redirect($target)->with('success', 'Password berhasil diperbarui.');
    }
}
