<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CatalogItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        Carbon::setLocale('id');

        $totalCatalogItems = CatalogItem::count();
        $totalBookings = Booking::count();
        $totalMembers = User::where('role', 'customer')->count();
        $activeQueueCount = Booking::whereIn('status', [
            'pending',
            'picked_up',
            'diagnosing',
            'in_progress',
        ])->count();

        // Grafik Booking 7 Hari Terakhir
        $startDate = Carbon::today()->subDays(6);
        $endDate = Carbon::today();

        $dailyCounts = Booking::select(
            DB::raw('DATE(created_at) as booking_date'),
            DB::raw('COUNT(*) as total')
        )
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->groupBy('booking_date')
            ->pluck('total', 'booking_date');

        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateKey = $date->format('Y-m-d');
            $chartLabels[] = $date->translatedFormat('d M');
            $chartData[] = (int) ($dailyCounts[$dateKey] ?? 0);
        }

        $recentBookings = Booking::with(['user', 'bookingItems'])
            ->latest()
            ->take(5)
            ->get();

        $recentCatalogItems = CatalogItem::latest()
            ->take(5)
            ->get();

        $pendingNotifications = Booking::where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();
        $pendingBookingCount = Booking::where('status', 'pending')->count();

        $todayFormatted = Carbon::now()->translatedFormat('l, d F Y');

        return view('admin.dashboard', compact(
            'totalCatalogItems',
            'totalBookings',
            'totalMembers',
            'activeQueueCount',
            'chartLabels',
            'chartData',
            'recentBookings',
            'recentCatalogItems',
            'pendingNotifications',
            'pendingBookingCount',
            'todayFormatted'
        ));
    }
}
