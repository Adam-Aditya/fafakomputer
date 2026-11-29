<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        $members = User::where('role', 'customer')
            ->withCount('bookings')
            ->latest()
            ->paginate(15);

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
