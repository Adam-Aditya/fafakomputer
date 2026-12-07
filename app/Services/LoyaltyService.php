<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\LoyaltyLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LoyaltyService
{
    /**
     * Tambahkan stamp loyalti untuk Member ketika booking berstatus completed.
     * Otomatis mengonversi setiap kelipatan 5 stamp menjadi 1 Voucher Gratis Deep Clean.
     */
    public function awardStampForCompletedBooking(Booking $booking): void
    {
        if (is_null($booking->user_id) || $booking->is_using_free_voucher) {
            return;
        }

        // Stamp loyalty hanya diberikan untuk permintaan servis, bukan pembelian produk katalog
        $orderType = $booking->initial_condition_notes['order_type'] ?? null;
        if (in_array($orderType, ['catalog_purchase', 'digital_product'], true)) {
            return;
        }

        DB::transaction(function () use ($booking) {
            // Hindari duplikasi pemberian stamp untuk tiket yang sama
            $alreadyAwarded = LoyaltyLog::where('booking_id', $booking->id)
                ->where('type', 'earn')
                ->exists();

            if ($alreadyAwarded) {
                return;
            }

            /** @var User|null $user */
            $user = User::lockForUpdate()->find($booking->user_id);
            if (!$user) {
                return;
            }

            $stampsEarned = 1;
            $user->service_stamp_count += $stampsEarned;

            LoyaltyLog::create([
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'type' => 'earn',
                'stamps_delta' => $stampsEarned,
                'description' => "Selesai servis tiket {$booking->ticket_code} (+{$stampsEarned} stamp)",
            ]);

            // Konversi otomatis jika mencapai 5/5
            if ($user->service_stamp_count >= 5) {
                $vouchersEarned = intdiv($user->service_stamp_count, 5);
                $stampsRedeemed = $vouchersEarned * 5;
                $user->service_stamp_count -= $stampsRedeemed;
                $user->free_service_voucher += $vouchersEarned;

                // Naikkan tier member secara bertahap
                $user->member_tier = match ($user->member_tier) {
                    'Basic Tier' => 'Pro Gamer',
                    'Pro Gamer' => 'Workstation',
                    default => $user->member_tier,
                };

                LoyaltyLog::create([
                    'user_id' => $user->id,
                    'booking_id' => $booking->id,
                    'type' => 'redeem',
                    'stamps_delta' => -$stampsRedeemed,
                    'description' => "Konversi otomatis 5/5 stamp menjadi {$vouchersEarned} Voucher Gratis Deep Clean",
                ]);
            }

            $user->save();
        });
    }
}
