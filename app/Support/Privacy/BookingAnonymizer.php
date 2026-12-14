<?php

namespace App\Support\Privacy;

use App\Models\Booking;
use Illuminate\Support\Facades\Storage;

/**
 * [Indeks KAMI 7.13–7.15] Anonimisasi data pribadi pada booking.
 *
 * Identitas (nama, WA, alamat, keluhan/catatan bebas, foto unit) dihapus;
 * data transaksi non-pribadi (kode tiket, layanan, harga, tanggal, status)
 * dipertahankan untuk laporan keuangan & garansi.
 */
class BookingAnonymizer
{
    /** Kunci initial_condition_notes yang aman dipertahankan (tidak memuat identitas). */
    private const SAFE_NOTE_KEYS = [
        'physical_condition', 'screen_condition', 'power_status', 'accessories',
        'subcategory_name', 'order_type', 'product_type', 'quantity',
        'installation_option', 'payment_method', 'voucher_code', 'discount_amount',
    ];

    public static function anonymize(Booking $booking): void
    {
        foreach ((array) ($booking->images_before_after ?? []) as $path) {
            if (is_string($path) && $path !== '') {
                Storage::disk('public')->delete($path);
            }
        }

        $notes = array_intersect_key(
            (array) ($booking->initial_condition_notes ?? []),
            array_flip(self::SAFE_NOTE_KEYS)
        );

        // saveQuietly: tidak memicu audit "updated" per baris; pencatatan dilakukan pemanggil.
        $booking->forceFill([
            'user_id' => null,
            'customer_name' => 'Anonim',
            'customer_wa' => 'ANON-'.$booking->getKey(),
            'pickup_address' => null,
            'issue_complaint' => '[dianonimkan]',
            'initial_condition_notes' => $notes,
            'images_before_after' => null,
            'anonymized_at' => now(),
        ])->saveQuietly();
    }
}
