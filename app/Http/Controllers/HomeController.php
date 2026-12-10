<?php

namespace App\Http\Controllers;

use App\Models\CatalogItem;
use App\Models\SiteSetting;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan Halaman Utama / Landing Page Modern Bento Grid fafakomputer.
     */
    public function index(): View
    {
        $catalogItems = CatalogItem::where('is_active', true)
            ->where('category', 'service')
            ->get();

        $pickupServiceEnabled = SiteSetting::getBool('pickup_service_enabled', true);
        $activeVouchers = Voucher::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', now()->toDateString());
            })
            ->where(function ($query) {
                $query->whereNull('max_uses')
                    ->orWhereColumn('used_count', '<', 'max_uses');
            })
            ->latest()
            ->take(3)
            ->get();

        return view('pages.landing', compact('catalogItems', 'pickupServiceEnabled', 'activeVouchers'));
    }
}

