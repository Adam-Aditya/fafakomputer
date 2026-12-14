<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Support\Audit\AuditLogger;
use App\Support\Privacy\BookingAnonymizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * [Indeks KAMI 7.11–7.14] Hak subjek data (UU PDP): akses, perbaikan,
 * dan penghapusan akun beserta datanya. Salinan data diberikan atas permintaan
 * melalui kontak di Kebijakan Privasi.
 */
class AccountController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();

        return view('account.show', [
            'user' => $user,
            'bookings' => $user->bookings()->with('bookingItems')->latest()->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_wa' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-]{6,22}$/', Rule::unique('users', 'phone_wa')->ignore($user->id)],
        ], [
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'phone_wa.unique' => 'Nomor WhatsApp ini sudah dipakai akun lain.',
            'phone_wa.regex' => 'Nomor WhatsApp hanya boleh berisi angka (boleh diawali +).',
        ]);

        $changes = array_diff_assoc($validated, $user->only(array_keys($validated)));
        $user->forceFill($validated)->save();

        if ($changes !== []) {
            AuditLogger::log('updated', "Pemilik akun memperbarui data pribadi: {$user->username}", $user, [], array_keys($changes), $user);
        }

        return redirect()->route('account.show')->with('success', 'Data akun berhasil diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Akun staf dikelola lewat prosedur admin, bukan hapus mandiri.
        abort_if($user->isStaff(), 403, 'Akun admin/teknisi tidak dapat dihapus dari halaman ini.');

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'confirmation' => ['required', 'in:HAPUS'],
        ], [
            'current_password.current_password' => 'Password salah.',
            'confirmation.in' => 'Ketik HAPUS (huruf kapital) untuk mengonfirmasi.',
        ]);

        $userId = $user->id;
        $bookingCount = 0;

        // Logout DULU: Auth::logout() menyimpan ulang remember_token lewat $user->save(),
        // yang akan meng-INSERT kembali user bila dijalankan setelah delete().
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        DB::transaction(function () use ($user, &$bookingCount) {
            foreach ($user->bookings()->get() as $booking) {
                BookingAnonymizer::anonymize($booking);
                $bookingCount++;
            }
            $user->loyaltyLogs()->delete();
            $user->delete();
        });

        // Catatan audit tanpa identitas: hanya ID internal.
        AuditLogger::log('account_deleted', "Member #{$userId} menghapus akunnya sendiri; {$bookingCount} booking dianonimkan.", actor: null);

        return redirect()->route('home')->with('booking_success', 'Akun dan data pribadi Anda telah dihapus.');
    }
}
