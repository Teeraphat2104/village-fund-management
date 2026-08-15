<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\LoanType;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $loans = $request->user()->loans()
            ->with('loanType')
            ->latest()
            ->paginate(10);

        return view('member.loans.index', compact('loans'));
    }

    public function create()
    {
        $loanTypes = LoanType::active()->get();

        return view('member.loans.create', compact('loanTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'loan_type_id' => 'required|exists:loan_types,id',
            'amount' => 'required|numeric|min:1',
            'terms' => 'required|integer|min:1',
            'purpose' => 'required|string',
        ]);

        $loanType = LoanType::findOrFail($request->loan_type_id);

        if ($request->amount > $loanType->max_amount) {
            return back()->withErrors([
                'amount' => 'จำนวนเงินเกินวงเงินสูงสุดของประเภทเงินกู้นี้ ('.number_format($loanType->max_amount, 2).' บาท)',
            ])->withInput();
        }

        if ($request->terms > $loanType->max_terms) {
            return back()->withErrors([
                'terms' => 'จำนวนงวดเกินสูงสุดที่กำหนด ('.$loanType->max_terms.' งวด)',
            ])->withInput();
        }

        $activeLoans = $request->user()->loans()
            ->whereIn('status', ['pending', 'under_review', 'approved', 'disbursed'])
            ->count();

        if ($activeLoans > 0) {
            return back()->withErrors([
                'amount' => 'คุณมีเงินกู้ที่ยังไม่เสร็จสิ้นอยู่ ไม่สามารถขอกู้เพิ่มได้',
            ]);
        }

        $request->user()->loans()->create([
            'loan_type_id' => $request->loan_type_id,
            'amount' => $request->amount,
            'terms' => $request->terms,
            'purpose' => $request->purpose,
            'status' => 'pending',
        ]);

        return redirect()->route('member.loans.index')
            ->with('success', 'ส่งคำขอกู้เงินสำเร็จ รอการตรวจสอบ');
    }

    public function show(Loan $loan)
    {
        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }

        $loan->load(['loanType', 'payments']);

        return view('member.loans.show', compact('loan'));
    }
}
