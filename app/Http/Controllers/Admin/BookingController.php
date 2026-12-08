<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\LoyaltyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(protected LoyaltyService $loyaltyService)
    {
    }

    public function index(Request $request): View
    {
        $query = Booking::with(['user', 'bookingItems.catalogItem']);

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('ticket_code', 'like', "%{$keyword}%")
                  ->orWhere('customer_name', 'like', "%{$keyword}%")
                  ->orWhere('customer_wa', 'like', "%{$keyword}%")
                  ->orWhere('laptop_brand_series', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,picked_up,diagnosing,in_progress,testing_qc,waiting_payment,completed,cancelled'],
            'total_price' => ['nullable', 'numeric', 'min:0'],
            'temp_before_celsius' => ['nullable', 'numeric', 'min:0', 'max:150'],
            'temp_after_celsius' => ['nullable', 'numeric', 'min:0', 'max:150'],
            'photo_before' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'photo_after' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $images = $booking->images_before_after ?? [];

        if ($request->hasFile('photo_before')) {
            if (!empty($images['before'])) {
                Storage::disk('public')->delete($images['before']);
            }
            $images['before'] = $request->file('photo_before')->store('bookings/before-after', 'public');
        }

        if ($request->hasFile('photo_after')) {
            if (!empty($images['after'])) {
                Storage::disk('public')->delete($images['after']);
            }
            $images['after'] = $request->file('photo_after')->store('bookings/before-after', 'public');
        }

        $tempBefore = $validated['temp_before_celsius'] ?? $booking->temp_before_celsius;
        $tempAfter = $validated['temp_after_celsius'] ?? $booking->temp_after_celsius;

        $finalTempDrop = $booking->final_temp_drop;
        if (!is_null($tempBefore) && !is_null($tempAfter)) {
            $diff = round((float) $tempAfter - (float) $tempBefore, 1);
            $diffFormatted = $diff <= 0 ? "{$diff}°C" : "+{$diff}°C";
            $finalTempDrop = "{$tempBefore}°C -> {$tempAfter}°C ({$diffFormatted})";
        }

        $totalPrice = $request->filled('total_price')
            ? (float) $validated['total_price']
            : (float) $booking->total_price;

        $booking->update([
            'status' => $validated['status'],
            'total_price' => $totalPrice,
            'temp_before_celsius' => $tempBefore,
            'temp_after_celsius' => $tempAfter,
            'final_temp_drop' => $finalTempDrop,
            'images_before_after' => $images,
        ]);

        if ($request->filled('total_price') && $booking->bookingItems()->count() === 1) {
            $booking->bookingItems()->update(['agreed_price' => $totalPrice]);
        }

        // Trigger otomatis LoyaltyService saat status menjadi completed & milik Member
        if ($validated['status'] === 'completed' && !is_null($booking->user_id)) {
            $this->loyaltyService->awardStampForCompletedBooking($booking);
        }

        return redirect()->route('admin.bookings.index')
            ->with('success', "Booking {$booking->ticket_code} berhasil diperbarui.");
    }
}
