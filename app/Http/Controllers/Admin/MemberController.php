<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Security\PasswordPolicy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', 'customer')
            ->withCount('bookings');

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%")
                  ->orWhere('phone_wa', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('tier') && $request->input('tier') !== 'all') {
            $query->where('member_tier', $request->input('tier'));
        }

        $members = $query->latest()->paginate(15)->withQueryString();

        return view('admin.members.index', compact('members'));
    }

    public function logs(User $user): JsonResponse
    {
        $logs = $user->loyaltyLogs()
            ->with('booking:id,ticket_code')
            ->latest()
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'type' => $log->type,
                    'stamps_delta' => $log->stamps_delta,
                    'description' => $log->description,
                    'ticket_code' => $log->booking?->ticket_code,
                    'created_at' => $log->created_at?->locale('id')->translatedFormat('d M Y, H:i'),
                ];
            });

        return response()->json([
            'member' => [
                'name' => $user->name,
                'phone_wa' => $user->phone_wa,
                'member_tier' => $user->member_tier,
                'service_stamp_count' => $user->service_stamp_count,
                'free_service_voucher' => $user->free_service_voucher,
            ],
            'logs' => $logs,
        ]);
    }

    public function resetPassword(User $user): RedirectResponse
    {
        if ($user->role !== 'customer') {
            abort(403, 'Hanya password akun member yang dapat direset.');
        }

        // [Indeks KAMI 6.15] Password acak unik, hanya ditampilkan sekali ke admin,
        // dan member wajib menggantinya saat login berikutnya.
        $temporaryPassword = PasswordPolicy::generateTemporary();

        $user->forceFill([
            'password' => Hash::make($temporaryPassword),
            'must_change_password' => true,
            'remember_token' => null,
        ])->save();

        return redirect()->route('admin.members.index')
            ->with('success', "Password member {$user->name} berhasil direset.")
            ->with('temporary_password', [
                'name' => $user->name,
                'password' => $temporaryPassword,
            ]);
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->role !== 'customer') {
            abort(403, 'Hanya akun member yang dapat dihapus.');
        }

        $memberName = $user->name;
        $user->delete();

        return redirect()->route('admin.members.index')
            ->with('success', "Member {$memberName} berhasil dihapus.");
    }
}
