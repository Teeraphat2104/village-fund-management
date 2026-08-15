<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FundTransaction;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\MemberSaving;
use App\Models\User;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function savings()
    {
        $savingsByMonth = MemberSaving::where('status', 'approved')
            ->selectRaw('month, sum(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $totalSavings = $savingsByMonth->sum('total');

        return view('admin.reports.savings', compact('savingsByMonth', 'totalSavings'));
    }

    public function loans()
    {
        $loansByType = Loan::with('loanType')
            ->selectRaw('loan_type_id, count(*) as count, sum(amount) as total_amount')
            ->groupBy('loan_type_id')
            ->get();

        $loansByStatus = Loan::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get();

        $totalLoans = Loan::where('status', 'disbursed')->sum('amount');

        return view('admin.reports.loans', compact('loansByType', 'loansByStatus', 'totalLoans'));
    }

    public function payments()
    {
        $paymentsByMonth = LoanPayment::where('status', 'paid')
            ->selectRaw("strftime('%Y-%m', paid_date) as month, sum(amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $overduePayments = LoanPayment::where('status', 'overdue')
            ->with('loan.user')
            ->get();

        $nplRate = LoanPayment::count() > 0
            ? (LoanPayment::where('status', 'overdue')->count() / LoanPayment::count()) * 100
            : 0;

        return view('admin.reports.payments', compact('paymentsByMonth', 'overduePayments', 'nplRate'));
    }

    public function finance()
    {
        $incomeByMonth = FundTransaction::where('type', 'income')
            ->selectRaw("strftime('%Y-%m', transaction_date) as month, sum(amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $expenseByMonth = FundTransaction::where('type', 'expense')
            ->selectRaw("strftime('%Y-%m', transaction_date) as month, sum(amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $totalIncome = FundTransaction::where('type', 'income')->sum('amount');
        $totalExpense = FundTransaction::where('type', 'expense')->sum('amount');

        return view('admin.reports.finance', compact('incomeByMonth', 'expenseByMonth', 'totalIncome', 'totalExpense'));
    }

    public function members()
    {
        $totalMembers = User::where('role', 'member')->count();
        $activeMembers = User::where('role', 'member')->where('status', 'active')->count();
        $pendingMembers = User::where('role', 'member')->where('status', 'pending')->count();
        $suspendedMembers = User::where('role', 'member')->where('status', 'suspended')->count();

        $membersWithSavings = User::where('role', 'member')
            ->whereHas('savings', fn ($q) => $q->where('status', 'approved'))
            ->withSum('savings', 'amount')
            ->get();

        return view('admin.reports.members', compact(
            'totalMembers',
            'activeMembers',
            'pendingMembers',
            'suspendedMembers',
            'membersWithSavings'
        ));
    }
}
