<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\CatalogItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_wa' => ['required', 'string', 'max:25'],
            'laptop_brand_series' => ['required', 'string', 'max:255'],
            'catalog_item_id' => ['nullable', 'exists:catalog_items,id'],
            'delivery_method' => ['required', 'in:pickup_courier,drop_off_delivery'],
            'pickup_address' => ['nullable', 'required_if:delivery_method,pickup_courier', 'string', 'max:500'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'scheduled_time_slot' => ['required', 'string', 'max:50'],
            'physical_condition' => ['required', 'string', 'max:100'],
            'screen_condition' => ['required', 'string', 'max:100'],
            'power_status' => ['required', 'string', 'max:100'],
            'accessories' => ['nullable', 'array'],
            'accessories.*' => ['string', 'max:100'],
            'customer_notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'pickup_address.required_if' => 'Alamat penjemputan wajib diisi jika memilih Kurir Safe-Box.',
        ]);

        $booking = DB::transaction(function () use ($validated) {
            $prefix = 'FK-' . now()->format('Ym') . '-';
            $latestId = (Booking::max('id') ?? 0) + 1;
            $ticketCode = $prefix . str_pad((string) $latestId, 3, '0', STR_PAD_LEFT);
            while (Booking::where('ticket_code', $ticketCode)->exists()) {
                $latestId++;
                $ticketCode = $prefix . str_pad((string) $latestId, 3, '0', STR_PAD_LEFT);
            }

            $catalogItem = !empty($validated['catalog_item_id'])
                ? CatalogItem::find($validated['catalog_item_id'])
                : null;

            $totalPrice = $catalogItem ? (float) $catalogItem->price_min : 0;

            $conditionSummary = "Fisik: {$validated['physical_condition']} | Layar: {$validated['screen_condition']} | Status: {$validated['power_status']}";
            $notes = trim((string) ($validated['customer_notes'] ?? ''));
            $issueComplaint = $notes !== '' ? $notes : $conditionSummary;

            $booking = Booking::create([
                'ticket_code' => $ticketCode,
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'],
                'customer_wa' => $validated['customer_wa'],
                'laptop_brand_series' => $validated['laptop_brand_series'],
                'issue_complaint' => $issueComplaint,
                'delivery_method' => $validated['delivery_method'],
                'pickup_address' => $validated['delivery_method'] === 'pickup_courier' ? ($validated['pickup_address'] ?? null) : null,
                'scheduled_date' => $validated['scheduled_date'],
                'scheduled_time_slot' => $validated['scheduled_time_slot'],
                'status' => 'pending',
                'initial_condition_notes' => [
                    'physical_condition' => $validated['physical_condition'],
                    'screen_condition' => $validated['screen_condition'],
                    'power_status' => $validated['power_status'],
                    'accessories' => $validated['accessories'] ?? [],
                    'customer_notes' => $notes !== '' ? $notes : null,
                ],
                'total_price' => $totalPrice,
            ]);

            if ($catalogItem) {
                BookingItem::create([
                    'booking_id' => $booking->id,
                    'catalog_item_id' => $catalogItem->id,
                    'item_name_snapshot' => $catalogItem->name,
                    'agreed_price' => $catalogItem->price_min,
                    'warranty_until' => now()->addDays($catalogItem->warranty_days)->toDateString(),
                ]);
            }

            return $booking;
        });

        return redirect()->route('home')
            ->with('booking_success', "Booking servis berhasil dibuat! Kode Tiket Anda: {$booking->ticket_code}");
    }
}
