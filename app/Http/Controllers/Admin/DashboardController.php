<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin overview dashboard.
     */
    public function index(): View
    {
        $stats = [
            'totalCouples' => Couple::count(),
            'activeCouples' => Couple::where('is_active', true)->count(),
            'totalUsers' => User::where('role', 'couple')->count(),
        ];

        $recentCouples = Couple::with('user')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentCouples'));
    }
}
