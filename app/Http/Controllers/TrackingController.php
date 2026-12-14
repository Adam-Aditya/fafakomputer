<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\Security\BruteForceGuard;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TrackingController extends Controller
{
    public function index(Request $request): Response
    {
        $ticketCode = trim((string) $request->query('ticket_code', ''));
        $customerWa = trim((string) $request->query('customer_wa', ''));

        $searchedBooking = null;
        $searchPerformed = false;
        $lockoutMessage = null;

        if ($ticketCode !== '' && $customerWa !== '') {
            // [Indeks KAMI 6.16] Lockout per IP setelah 5x pencarian tiket gagal,
            // mencegah enumerasi kode tiket / nomor WA.
            $guard = BruteForceGuard::forTracking();
            $lockoutMessage = $guard->lockoutMessage($request);

            if ($lockoutMessage === null) {
                $searchPerformed = true;
                $searchedBooking = Booking::with('bookingItems')
                    ->where('ticket_code', $ticketCode)
                    ->where('customer_wa', $customerWa)
                    ->first();

                if ($searchedBooking) {
                    $guard->clear($request);
                } else {
                    $lockoutMessage = $guard->hitQuietly($request);
                }
            }
        }

        $memberBookings = collect();
        if (auth()->check()) {
            $memberBookings = Booking::with('bookingItems')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        }

        return response()->view('pages.tracking', compact(
            'memberBookings',
            'searchedBooking',
            'searchPerformed',
            'ticketCode',
            'customerWa',
            'lockoutMessage'
        ), $lockoutMessage ? 429 : 200);
    }
}
