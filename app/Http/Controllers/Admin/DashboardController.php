<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FundTransaction;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\MemberSaving;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalMembers = User::where('role', 'member')->count();
        $activeMembers = User::where('role', 'member')->where('status', 'active')->count();
        $pendingMembers = User::where('role', 'member')->where('status', 'pending')->count();

        $totalSavings = MemberSaving::where('status', 'approved')->sum('amount');
        $totalLoans = Loan::where('status', 'disbursed')->sum('amount');
        $totalPayments = LoanPayment::where('status', 'paid')->sum('amount');

        $pendingLoans = Loan::where('status', 'pending')->count();
        $pendingPayments = LoanPayment::where('slip_status', 'pending')->count();
        $pendingSavings = MemberSaving::where('status', 'pending')->count();

        $recentLoans = Loan::with(['user', 'loanType'])
            ->latest()
            ->take(10)
            ->get();

        $incomeThisMonth = FundTransaction::where('type', 'income')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');

        $expenseThisMonth = FundTransaction::where('type', 'expense')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');

        $overduePayments = LoanPayment::where('status', 'overdue')
            ->with('loan.user')
            ->count();

        return view('admin.dashboard', compact(
            'totalMembers',
            'activeMembers',
            'pendingMembers',
            'totalSavings',
            'totalLoans',
            'totalPayments',
            'pendingLoans',
            'pendingPayments',
            'pendingSavings',
            'recentLoans',
            'incomeThisMonth',
            'expenseThisMonth',
            'overduePayments'
        ));
    }
}
