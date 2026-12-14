<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\CatalogItem;
use App\Models\SiteSetting;
use App\Support\TicketCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function bookedSlots(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $date = $validated['date'] ?? now()->toDateString();

        $bookedSlots = Booking::whereDate('scheduled_date', $date)
            ->where('status', '!=', 'cancelled')
            ->pluck('scheduled_time_slot')
            ->values();

        return response()->json([
            'date' => $date,
            'booked_slots' => $bookedSlots,
        ]);
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_wa' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9][0-9\s\-]{6,22}$/'], // [6.26] hanya format nomor telepon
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
            'subcategory_name' => ['nullable', 'string', 'max:150'],
            'subcategory_note' => ['nullable', 'string', 'max:255'],
            'thermal_paste_option' => ['nullable', 'string', 'max:150'],
            'thermal_paste_note' => ['nullable', 'string', 'max:255'],
            'battery_option' => ['nullable', 'string', 'max:150'],
            'battery_note' => ['nullable', 'string', 'max:255'],
            'use_free_voucher' => ['nullable', 'boolean'],
            'customer_notes' => ['nullable', 'string', 'max:2000'],
            'privacy_consent' => ['accepted'], // [5.14 / 7.10] persetujuan PDP wajib
        ], [
            'privacy_consent.accepted' => 'Anda perlu menyetujui Kebijakan Privasi untuk melanjutkan.',
            'pickup_address.required_if' => 'Alamat penjemputan wajib diisi jika memilih Kurir fafakomputer.',
            'customer_wa.regex' => 'Nomor WhatsApp hanya boleh berisi angka (boleh diawali +).',
        ]);

        if ($validated['delivery_method'] === 'pickup_courier' && !SiteSetting::getBool('pickup_service_enabled', true)) {
            throw ValidationException::withMessages([
                'delivery_method' => 'Layanan antar-jemput Kurir fafakomputer sedang tidak aktif. Silakan pilih Kirim Mandiri.',
            ]);
        }

        $booking = DB::transaction(function () use ($validated, $request) {
            $slotTaken = Booking::whereDate('scheduled_date', $validated['scheduled_date'])
                ->where('scheduled_time_slot', $validated['scheduled_time_slot'])
                ->where('status', '!=', 'cancelled')
                ->lockForUpdate()
                ->exists();

            if ($slotTaken) {
                throw ValidationException::withMessages([
                    'scheduled_time_slot' => "Slot waktu {$validated['scheduled_time_slot']} pada tanggal tersebut sudah dibooking. Silakan pilih slot waktu atau tanggal lain.",
                ]);
            }

            // [Indeks KAMI 6.30] Suffix acak, bukan nomor urut yang bisa ditebak.
            $ticketCode = TicketCode::generate('FK');

            $catalogItem = !empty($validated['catalog_item_id'])
                ? CatalogItem::find($validated['catalog_item_id'])
                : null;

            $totalPrice = $catalogItem ? (float) $catalogItem->price_min : 0;
            $itemNameSnapshot = $catalogItem?->name;

            $selectedSubName = $validated['subcategory_name']
                ?? $validated['thermal_paste_option']
                ?? $validated['battery_option']
                ?? null;
            $selectedSubNote = $validated['subcategory_note']
                ?? $validated['thermal_paste_note']
                ?? $validated['battery_note']
                ?? null;

            if ($catalogItem && $selectedSubName) {
                $matchedSub = collect($catalogItem->subcategories ?? [])->firstWhere('name', $selectedSubName);
                if ($matchedSub) {
                    $totalPrice = (!empty($matchedSub['is_custom_price']) || is_null($matchedSub['price']))
                        ? 0
                        : (float) $matchedSub['price'];
                } else {
                    $totalPrice = match ($selectedSubName) {
                        'Pasta dari kami (fafakomputer)', 'Baterai dari pelanggan (bawa sendiri)' => 75000,
                        'Pasta dari pelanggan (bawa sendiri)' => 50000,
                        'Request pasta tertentu', 'Baterai dari kami (fafakomputer)', 'Request baterai tertentu' => 0,
                        default => $totalPrice,
                    };
                }
                $itemNameSnapshot = "{$catalogItem->name} ({$selectedSubName})";
            }

            $conditionSummary = "Fisik: {$validated['physical_condition']} | Layar: {$validated['screen_condition']} | Status: {$validated['power_status']}";
            if (!empty($selectedSubName)) {
                $subInfo = $selectedSubName;
                if (!empty($selectedSubNote)) {
                    $subInfo .= " ({$selectedSubNote})";
                }
                $conditionSummary .= " | Varian: {$subInfo}";
            }

            $useFreeVoucher = false;
            if (
                $request->boolean('use_free_voucher')
                && auth()->check()
                && $catalogItem
                && str_contains(strtolower($catalogItem->name), 'deep clean')
            ) {
                /** @var \App\Models\User|null $member */
                $member = \App\Models\User::find(auth()->id());
                if ($member && $member->free_service_voucher > 0) {
                    $useFreeVoucher = true;
                    $totalPrice = 0;
                }
            }

            $notes = trim((string) ($validated['customer_notes'] ?? ''));
            $issueComplaint = $notes !== '' ? $notes : $conditionSummary;
            if ($useFreeVoucher) {
                $issueComplaint = '[Klaim Voucher Gratis Deep Clean] ' . $issueComplaint;
            }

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
                    'subcategory_name' => $selectedSubName,
                    'subcategory_note' => $selectedSubNote,
                    'customer_notes' => $notes !== '' ? $notes : null,
                ],
                'is_using_free_voucher' => $useFreeVoucher,
                'total_price' => $totalPrice,
                'privacy_consent_at' => now(),
                'privacy_policy_version' => config('security.privacy.policy_version'),
            ]);

            if ($catalogItem) {
                BookingItem::create([
                    'booking_id' => $booking->id,
                    'catalog_item_id' => $catalogItem->id,
                    'item_name_snapshot' => $itemNameSnapshot ?? $catalogItem->name,
                    'agreed_price' => $totalPrice,
                    'warranty_until' => now()->addDays($catalogItem->warranty_days)->toDateString(),
                ]);
            }

            return $booking;
        });

        $booking->load('bookingItems');
        $serviceName = $booking->bookingItems->first()->item_name_snapshot ?? 'Diagnosa / Konsultasi Umum';

        return redirect()->route('home')
            ->with('booking_success', "Booking servis berhasil dibuat! Kode Tiket Anda: {$booking->ticket_code}")
            ->with('booking_ticket_info', [
                'ticket_code' => $booking->ticket_code,
                'customer_wa' => $booking->customer_wa,
                'customer_name' => $booking->customer_name,
                'laptop_brand_series' => $booking->laptop_brand_series,
                'service_name' => $serviceName,
                'delivery_method' => $booking->delivery_method === 'pickup_courier' ? 'Kurir fafakomputer' : 'Kirim Mandiri / Drop-off',
                'scheduled_date' => $booking->scheduled_date?->format('d/m/Y') ?? $validated['scheduled_date'],
                'scheduled_time_slot' => $booking->scheduled_time_slot,
                'pickup_address' => $booking->pickup_address,
                'is_using_free_voucher' => $booking->is_using_free_voucher,
                'total_price' => (float) $booking->total_price,
            ]);
    }
}
