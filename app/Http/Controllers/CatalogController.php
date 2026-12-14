<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\CatalogItem;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\Voucher;
use App\Support\TicketCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = CatalogItem::where('is_active', true)
            ->where('category', 'sparepart');

        if ($request->filled('product_type') && in_array($request->input('product_type'), ['physical', 'digital'], true)) {
            $query->where('product_type', $request->input('product_type'));
        }

        if ($request->filled('min_price')) {
            $query->where('price_min', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price_min', '<=', (float) $request->input('max_price'));
        }

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'ilike', "%{$keyword}%")
                  ->orWhere('description', 'ilike', "%{$keyword}%");
            });
        }

        $sort = $request->input('sort', 'relevant');
        match ($sort) {
            'price_asc' => $query->orderBy('price_min', 'asc'),
            'price_desc' => $query->orderBy('price_min', 'desc'),
            default => $query->latest(),
        };

        $items = $query->paginate(9)->withQueryString();
        $totalPhysical = CatalogItem::where('is_active', true)->where('category', 'sparepart')->where('product_type', 'physical')->count();
        $totalDigital = CatalogItem::where('is_active', true)->where('category', 'sparepart')->where('product_type', 'digital')->count();

        $pickupServiceEnabled = SiteSetting::getBool('pickup_service_enabled', true);

        return view('pages.catalog', compact(
            'pickupServiceEnabled',
            'items',
            'totalPhysical',
            'totalDigital',
            'sort'
        ));
    }

    public function checkVoucher(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        $subtotal = max(0, (float) $request->query('subtotal', 0));

        if ($code === '') {
            return response()->json(['valid' => false, 'discount_amount' => 0, 'message' => 'Masukkan kode promo jika tersedia.']);
        }

        $voucher = Voucher::where('code', $code)->first();
        if ($voucher) {
            $error = $voucher->validateForSubtotal($subtotal);
            if ($error) {
                return response()->json(['valid' => false, 'discount_amount' => 0, 'message' => $error]);
            }

            $discount = $voucher->calculateDiscount($subtotal);
            $label = $voucher->discount_type === 'percent'
                ? "Diskon {$voucher->discount_value}% (Potongan Rp " . number_format($discount, 0, ',', '.') . ')'
                : 'Potongan Rp ' . number_format($discount, 0, ',', '.');

            return response()->json([
                'valid' => true,
                'code' => $voucher->code,
                'discount_amount' => $discount,
                'message' => "Voucher {$voucher->code} aktif: {$label}",
            ]);
        }

        // Fallback kode promo bawaan jika belum dibuat di DB
        $legacyDiscounts = ['FAFA10' => 10000, 'DISKON25' => 25000, 'HEMAT50' => 50000];
        if (isset($legacyDiscounts[$code])) {
            $discount = $legacyDiscounts[$code];
            return response()->json([
                'valid' => true,
                'code' => $code,
                'discount_amount' => $discount,
                'message' => "Voucher {$code} aktif: Potongan Rp " . number_format($discount, 0, ',', '.'),
            ]);
        }

        return response()->json([
            'valid' => false,
            'discount_amount' => 0,
            'message' => 'Kode voucher tidak ditemukan.',
        ]);
    }

    public function order(Request $request): RedirectResponse
    {
        $request->validate([
            'catalog_item_id' => ['required', 'integer', 'exists:catalog_items,id'],
        ]);

        $catalogItem = CatalogItem::where('is_active', true)->find($request->integer('catalog_item_id'));
        if (!$catalogItem) {
            throw ValidationException::withMessages([
                'catalog_item_id' => 'Produk ini sudah tidak tersedia.',
            ]);
        }
        $isDigital = ($catalogItem->product_type ?? 'physical') === 'digital';

        $rules = [
            'catalog_item_id' => ['required', 'exists:catalog_items,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'subcategory_name' => ['nullable', 'string', 'max:150'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
            'use_free_voucher' => ['nullable', 'boolean'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_wa' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9][0-9\s\-]{6,22}$/'], // [6.26] hanya format nomor telepon
            'payment_method' => ['nullable', 'in:transfer_qris,cod_courier,pay_at_workshop'],
            'customer_notes' => ['nullable', 'string', 'max:2000'],
            'privacy_consent' => ['accepted'], // [5.14 / 7.10] persetujuan PDP wajib
        ];

        if (!$isDigital) {
            $rules['installation_option'] = ['required', 'in:part_only,with_installation'];
            $rules['laptop_brand_series'] = ['required', 'string', 'max:255'];
            $rules['delivery_method'] = ['required', 'in:pickup_courier,drop_off_delivery'];
            $rules['pickup_address'] = ['nullable', 'required_if:delivery_method,pickup_courier', 'string', 'max:500'];
            $rules['scheduled_date'] = ['required', 'date', 'after_or_equal:today'];
            $rules['scheduled_time_slot'] = ['required', 'string', 'max:50'];
        } else {
            $rules['installation_option'] = ['nullable', 'string'];
            $rules['laptop_brand_series'] = ['nullable', 'string', 'max:255'];
            $rules['delivery_method'] = ['nullable', 'string'];
            $rules['pickup_address'] = ['nullable', 'string', 'max:500'];
            $rules['scheduled_date'] = ['nullable', 'date'];
            $rules['scheduled_time_slot'] = ['nullable', 'string', 'max:50'];
        }

        $validated = $request->validate($rules, [
            'pickup_address.required_if' => 'Alamat penjemputan/pengantaran wajib diisi jika memilih Kurir fafakomputer.',
            'privacy_consent.accepted' => 'Anda perlu menyetujui Kebijakan Privasi untuk melanjutkan.',
            'customer_wa.regex' => 'Nomor WhatsApp hanya boleh berisi angka (boleh diawali +).',
        ]);

        if (!$isDigital && $validated['delivery_method'] === 'pickup_courier' && !SiteSetting::getBool('pickup_service_enabled', true)) {
            throw ValidationException::withMessages([
                'delivery_method' => 'Layanan antar-jemput Kurir fafakomputer sedang tidak aktif. Silakan pilih Kirim Mandiri / Ambil di Lokasi.',
            ]);
        }

        $booking = DB::transaction(function () use ($validated, $request, $isDigital) {
            /** @var CatalogItem $item */
            $item = CatalogItem::lockForUpdate()->findOrFail($validated['catalog_item_id']);
            $qty = (int) $validated['quantity'];

            if (!is_null($item->stock) && $item->stock < $qty) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$item->name} tidak mencukupi (tersisa {$item->stock} unit).",
                ]);
            }

            $unitPrice = (float) $item->price_min;
            $selectedSub = $validated['subcategory_name'] ?? null;
            if ($selectedSub && !empty($item->subcategories)) {
                $matched = collect($item->subcategories)->firstWhere('name', $selectedSub);
                if ($matched && empty($matched['is_custom_price']) && !is_null($matched['price'])) {
                    $unitPrice = (float) $matched['price'];
                }
            }

            $installOption = $isDigital ? 'digital' : ($validated['installation_option'] ?? 'part_only');
            $installFee = (!$isDigital && $installOption === 'with_installation') ? 50000 : 0;
            $subtotal = ($unitPrice * $qty) + $installFee;

            $useFreeVoucher = false;
            if (!$isDigital && $request->boolean('use_free_voucher') && auth()->check()) {
                /** @var User|null $user */
                $user = User::lockForUpdate()->find(auth()->id());
                if ($user && $user->free_service_voucher > 0) {
                    $useFreeVoucher = true;
                    $user->decrement('free_service_voucher');
                    $installFee = 0;
                    $subtotal = $unitPrice * $qty;
                }
            }

            $discount = 0;
            $voucherCode = strtoupper(trim((string) ($validated['voucher_code'] ?? '')));
            if ($voucherCode !== '') {
                $voucher = Voucher::where('code', $voucherCode)->lockForUpdate()->first();
                if ($voucher) {
                    $error = $voucher->validateForSubtotal($subtotal);
                    if ($error) {
                        throw ValidationException::withMessages(['voucher_code' => $error]);
                    }
                    $discount = $voucher->calculateDiscount($subtotal);
                    $voucher->increment('used_count');
                } elseif ($voucherCode === 'FAFA10') {
                    $discount = 10000;
                } elseif ($voucherCode === 'DISKON25') {
                    $discount = 25000;
                } elseif ($voucherCode === 'HEMAT50') {
                    $discount = 50000;
                } else {
                    throw ValidationException::withMessages(['voucher_code' => 'Kode voucher tidak valid.']);
                }
            }

            $totalPrice = max(0, $subtotal - $discount);

            // [Indeks KAMI 6.30] Suffix acak, bukan nomor urut yang bisa ditebak.
            $ticketCode = TicketCode::generate('ORD');

            $installLabel = match ($installOption) {
                'with_installation' => 'Sekalian Pasang di Workshop',
                'digital' => 'Produk Digital',
                default => 'Beli Barang Saja',
            };

            $paymentMethod = $isDigital ? 'transfer_qris' : ($validated['payment_method'] ?? 'transfer_qris');
            $paymentLabel = match ($paymentMethod) {
                'cod_courier' => 'Bayar di Tempat / COD Kurir',
                'pay_at_workshop' => 'Bayar di Workshop',
                default => 'Transfer Bank / QRIS (via WhatsApp)',
            };

            $notes = trim((string) ($validated['customer_notes'] ?? ''));
            $issueSummary = "Order Katalog: {$qty}x {$item->name}"
                . ($selectedSub ? " ({$selectedSub})" : '')
                . " | {$installLabel}"
                . " | Bayar: {$paymentLabel}"
                . ($voucherCode !== '' ? " | Voucher: {$voucherCode}" : '')
                . ($notes !== '' ? " | Catatan: {$notes}" : '');

            $deliveryMethod = $isDigital ? 'digital_delivery' : $validated['delivery_method'];

            $booking = Booking::create([
                'ticket_code' => $ticketCode,
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'],
                'customer_wa' => $validated['customer_wa'],
                'laptop_brand_series' => !empty($validated['laptop_brand_series']) ? $validated['laptop_brand_series'] : 'Produk Digital',
                'issue_complaint' => $issueSummary,
                'delivery_method' => $deliveryMethod,
                'pickup_address' => (!$isDigital && $deliveryMethod === 'pickup_courier') ? ($validated['pickup_address'] ?? null) : null,
                'scheduled_date' => $isDigital ? now()->toDateString() : $validated['scheduled_date'],
                'scheduled_time_slot' => $isDigital ? 'Digital' : $validated['scheduled_time_slot'],
                'status' => 'pending',
                'initial_condition_notes' => [
                    'order_type' => $isDigital ? 'digital_product' : 'catalog_purchase',
                    'product_type' => $item->product_type ?? 'physical',
                    'quantity' => $qty,
                    'subcategory_name' => $selectedSub,
                    'installation_option' => $installLabel,
                    'payment_method' => $paymentLabel,
                    'voucher_code' => $voucherCode !== '' ? $voucherCode : null,
                    'discount_amount' => $discount,
                    'customer_notes' => $notes !== '' ? $notes : null,
                ],
                'is_using_free_voucher' => $useFreeVoucher,
                'total_price' => $totalPrice,
                'privacy_consent_at' => now(),
                'privacy_policy_version' => config('security.privacy.policy_version'),
            ]);

            BookingItem::create([
                'booking_id' => $booking->id,
                'catalog_item_id' => $item->id,
                'item_name_snapshot' => "{$qty}x {$item->name}" . ($selectedSub ? " ({$selectedSub})" : ''),
                'agreed_price' => $totalPrice,
                'warranty_until' => now()->addDays($item->warranty_days)->toDateString(),
            ]);

            if (!is_null($item->stock)) {
                $item->decrement('stock', $qty);
            }

            return $booking;
        });

        $formattedTotal = number_format((float) $booking->total_price, 0, ',', '.');
        $productTypeLabel = $isDigital ? 'Produk Digital' : 'Produk Fisik';
        $paymentLabel = $booking->initial_condition_notes['payment_method'] ?? 'Transfer Bank / QRIS (via WhatsApp)';
        $discountAmount = (float) ($booking->initial_condition_notes['discount_amount'] ?? 0);
        $voucherUsed = $booking->initial_condition_notes['voucher_code'] ?? null;

        $waLines = [
            "*KONFIRMASI PESANAN KATALOG - fafakomputer*",
            "• Kode Pesanan: {$booking->ticket_code}",
            "• Produk: {$booking->bookingItems->first()?->item_name_snapshot}",
            "• Kategori: {$productTypeLabel}",
        ];

        if ($discountAmount > 0 && $voucherUsed) {
            $waLines[] = "• Diskon ({$voucherUsed}): -Rp " . number_format($discountAmount, 0, ',', '.');
        }

        $waLines[] = "• Total Pembayaran: Rp {$formattedTotal}";
        $waLines[] = "• Metode Bayar: {$paymentLabel}";
        $waLines[] = "• Nama: {$booking->customer_name}";
        $waLines[] = "• No. WA: {$booking->customer_wa}";

        if (!$isDigital) {
            $deliveryLabel = $booking->delivery_method === 'pickup_courier' ? 'Kurir fafakomputer' : 'Kirim Mandiri / Ambil di Lokasi';
            $waLines[] = "• Laptop: {$booking->laptop_brand_series}";
            $waLines[] = "• Pengambilan: {$deliveryLabel} ({$booking->scheduled_date?->format('d/m/Y')} {$booking->scheduled_time_slot})";
            if ($booking->pickup_address) {
                $waLines[] = "• Alamat: {$booking->pickup_address}";
            }
        }

        if (!empty($validated['customer_notes'])) {
            $waLines[] = "• Catatan: {$validated['customer_notes']}";
        }

        $waLines[] = "• Cek Status: " . route('tracking.index', ['ticket_code' => $booking->ticket_code]);
        $waLines[] = "";
        $waLines[] = $isDigital || str_contains($paymentLabel, 'Transfer')
            ? "Mohon informasi QRIS / nomor rekening pembayaran agar pesanan saya dapat segera diproses. Terima kasih!"
            : "Mohon konfirmasi jadwal pesanan saya. Terima kasih!";

        $waUrl = 'https://wa.me/62895365035256?text=' . rawurlencode(implode("\n", $waLines));

        return redirect()->away($waUrl);
    }
}
