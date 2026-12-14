<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

/**
 * [Indeks KAMI 7.15] Pemicu tugas terjadwal untuk Vercel Cron (serverless
 * tidak menjalankan `schedule:run`). Dilindungi header
 * "Authorization: Bearer <CRON_SECRET>" yang dikirim otomatis oleh Vercel.
 */
class CronController extends Controller
{
    public function retention(Request $request): JsonResponse
    {
        $secret = (string) config('services.cron.secret');

        if ($secret === '' || ! hash_equals('Bearer '.$secret, (string) $request->header('Authorization'))) {
            abort(404);
        }

        Artisan::call('privacy:purge-bookings');
        $bookings = trim(Artisan::output());
        Artisan::call('audit:prune');
        $audit = trim(Artisan::output());

        return response()->json(['bookings' => $bookings, 'audit_logs' => $audit]);
    }
}
