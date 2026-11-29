<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(Request $request): View
    {
        $ticketCode = trim((string) $request->query('ticket_code', ''));
        $customerWa = trim((string) $request->query('customer_wa', ''));

        $searchedBooking = null;
        $searchPerformed = false;

        if ($ticketCode !== '' && $customerWa !== '') {
            $searchPerformed = true;
            $searchedBooking = Booking::with('bookingItems')
                ->where('ticket_code', $ticketCode)
                ->where('customer_wa', $customerWa)
                ->first();
        }

        $memberBookings = collect();
        if (auth()->check()) {
            $memberBookings = Booking::with('bookingItems')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        }

        return view('pages.tracking', compact(
            'memberBookings',
            'searchedBooking',
            'searchPerformed',
            'ticketCode',
            'customerWa'
        ));
    }
}
