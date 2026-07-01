<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'     => User::count(),
            'verified_users'  => User::whereNotNull('email_verified_at')->count(),
            'unverified_users'=> User::whereNull('email_verified_at')->count(),
            'new_this_month'  => User::whereMonth('created_at', now()->month)
                                     ->whereYear('created_at', now()->year)
                                     ->count(),
            'super_admins'    => User::where('role', 'super_admin')->count(),
        ];

        $recent_users = User::latest()->take(8)->get();

        // Build last-7-days registration chart data
        $registrations = User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date');

        $dates  = [];
        $counts = [];
        for ($i = 6; $i >= 0; $i--) {
            $day      = now()->subDays($i)->toDateString();
            $dates[]  = now()->subDays($i)->format('M d');
            $counts[] = $registrations[$day] ?? 0;
        }

        $chart_data = compact('dates', 'counts');

        return view('admin.dashboard', compact('stats', 'recent_users', 'chart_data'));
    }
}
