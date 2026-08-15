<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalSavings = $user->savings()
            ->where('status', 'approved')
            ->sum('amount');

        $outstandingDebt = $user->loans()
            ->where('status', 'disbursed')
            ->sum('amount');

        $recentLoans = $user->loans()
            ->with('loanType')
            ->latest()
            ->take(5)
            ->get();

        $recentSavings = $user->savings()
            ->latest()
            ->take(5)
            ->get();

        $unreadNotifications = $user->notifications()
            ->whereNull('read_at')
            ->count();

        $recentNotifications = $user->notifications()
            ->latest()
            ->take(5)
            ->get();

        return view('member.dashboard', compact(
            'totalSavings',
            'outstandingDebt',
            'recentLoans',
            'recentSavings',
            'unreadNotifications',
            'recentNotifications'
        ));
    }
}
