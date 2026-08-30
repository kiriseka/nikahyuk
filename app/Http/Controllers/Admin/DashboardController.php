<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Coupon;
use App\Models\Guest;
use App\Models\GuestbookMessage;
use App\Models\Order;
use App\Models\Template;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the enhanced admin overview dashboard.
     */
    public function index(): View
    {
        $stats = [
            'totalCouples' => Couple::count(),
            'activeCouples' => Couple::where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('subscription_expires_at')
                        ->orWhere('subscription_expires_at', '>', now());
                })->count(),
            'expiredCouples' => Couple::whereNotNull('subscription_expires_at')
                ->where('subscription_expires_at', '<=', now())
                ->count(),
            'premiumCouples' => Couple::whereIn('plan', ['bronze', 'silver', 'gold', 'premium'])->count(),
            'totalGuests' => Guest::count(),
            'attendingGuests' => Guest::where('rsvp_status', 'attending')->count(),
            'totalMessages' => GuestbookMessage::count(),
            'pendingMessages' => GuestbookMessage::where('is_approved', false)->count(),
            'activeCoupons' => Coupon::active()->count(),
            'totalCoupons' => Coupon::count(),
            'totalPaidOrders' => Order::where('status', Order::STATUS_PAID)->count(),
            'totalRevenue' => Order::where('status', Order::STATUS_PAID)->sum('amount'),
        ];

        $recentCouples = Couple::with(['user', 'template'])
            ->latest()
            ->limit(6)
            ->get();

        $upcomingWeddings = Couple::whereNotNull('wedding_date')
            ->where('wedding_date', '>=', now()->toDateString())
            ->orderBy('wedding_date')
            ->limit(5)
            ->get();

        $templates = Template::withCount('couples')
            ->orderByDesc('couples_count')
            ->get();

        $activeCoupons = Coupon::active()
            ->latest()
            ->limit(4)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentCouples', 'upcomingWeddings', 'templates', 'activeCoupons'));
    }
}
