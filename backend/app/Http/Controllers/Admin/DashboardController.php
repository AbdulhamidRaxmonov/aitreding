<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChartAnalysis;
use App\Models\Signal;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'         => User::where('role', 'user')->count(),
            'active_users'        => User::where('role', 'user')->where('status', 'active')->count(),
            'premium_users'       => Subscription::where('status', 'active')->where('ends_at', '>', now())->distinct('user_id')->count('user_id'),
            'total_analyses'      => ChartAnalysis::count(),
            'analyses_today'      => ChartAnalysis::whereDate('created_at', today())->count(),
            'active_signals'      => Signal::where('status', 'active')->count(),
            'total_revenue'       => Subscription::where('status', 'active')->sum('amount_paid'),
            'revenue_this_month'  => Subscription::where('status', 'active')
                                        ->whereMonth('created_at', now()->month)
                                        ->sum('amount_paid'),
            'new_users_today'     => User::where('role', 'user')->whereDate('created_at', today())->count(),
            'new_users_this_month'=> User::where('role', 'user')->whereMonth('created_at', now()->month)->count(),
        ];

        $recentUsers     = User::where('role', 'user')->latest()->take(5)->get();
        $recentAnalyses  = ChartAnalysis::with('user:id,name,email')->latest()->take(5)->get();
        $recentSignals   = Signal::latest()->take(5)->get();

        // Monthly revenue chart data (last 6 months)
        $revenueData = collect(range(5, 0))->map(function ($i) {
            $month = now()->subMonths($i);
            return [
                'month'   => $month->format('M Y'),
                'revenue' => Subscription::whereYear('created_at', $month->year)
                                ->whereMonth('created_at', $month->month)
                                ->sum('amount_paid'),
                'users'   => User::whereYear('created_at', $month->year)
                                ->whereMonth('created_at', $month->month)
                                ->count(),
            ];
        });

        return view('admin.dashboard.index', compact('stats', 'recentUsers', 'recentAnalyses', 'recentSignals', 'revenueData'));
    }

    public function stats()
    {
        return response()->json([
            'analyses_by_market' => ChartAnalysis::selectRaw('market_type, count(*) as count')
                ->groupBy('market_type')->pluck('count', 'market_type'),
            'signals_by_status'  => Signal::selectRaw('status, count(*) as count')
                ->groupBy('status')->pluck('count', 'status'),
        ]);
    }
}
