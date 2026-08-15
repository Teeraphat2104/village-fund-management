<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\LoanPayment;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['user', 'loanType']);

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $loans = $query->latest()->paginate(20);

        return view('admin.loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $loan->load(['user', 'loanType', 'payments']);

        return view('admin.loans.show', compact('loan'));
    }

    public function review(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'คำขอกู้นี้ไม่ได้อยู่ในสถานะรอตรวจสอบ');
        }

        $loan->update(['status' => 'under_review']);

        return back()->with('success', 'เปลี่ยนสถานะเป็นกำลังพิจารณาแล้ว');
    }

    public function approve(Request $request, Loan $loan)
    {
        $request->validate([
            'approved_amount' => 'required|numeric|min:1',
        ]);

        if (! in_array($loan->status, ['pending', 'under_review'])) {
            return back()->with('error', 'คำขอกู้นี้ไม่สามารถอนุมัติได้');
        }

        $loan->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_amount' => $request->approved_amount,
        ]);

        $loan->user->notifications()->create([
            'title' => 'คำขอกู้ได้รับการอนุมัติ',
            'message' => "คำขอกู้เงินจำนวน {$request->approved_amount} บาท ได้รับการอนุมัติแล้ว",
            'type' => 'loan_status',
        ]);

        return back()->with('success', 'อนุมัติคำขอกู้สำเร็จ');
    }

    public function reject(Request $request, Loan $loan)
    {
        $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        if (! in_array($loan->status, ['pending', 'under_review'])) {
            return back()->with('error', 'คำขอกู้นี้ไม่สามารถปฏิเสธได้');
        }

        $loan->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        $loan->user->notifications()->create([
            'title' => 'คำขอกู้ไม่ได้รับการอนุมัติ',
            'message' => "คำขอกู้เงินของคุณไม่ได้รับการอนุมัติ เหตุผล: {$request->rejection_reason}",
            'type' => 'loan_status',
        ]);

        return back()->with('success', 'ปฏิเสธคำขอกู้สำเร็จ');
    }

    public function disburse(Loan $loan)
    {
        if ($loan->status !== 'approved') {
            return back()->with('error', 'คำขอกู้นี้ยังไม่ได้รับการอนุมัติ');
        }

        $loan->update([
            'status' => 'disbursed',
            'disbursed_at' => now(),
        ]);

        $terms = $loan->terms;
        $approvedAmount = $loan->approved_amount;
        $interestRate = $loan->loanType->interest_rate / 100;
        $monthlyInterest = ($approvedAmount * $interestRate) / $terms;
        $monthlyPrincipal = $approvedAmount / $terms;

        for ($i = 1; $i <= $terms; $i++) {
            LoanPayment::create([
                'loan_id' => $loan->id,
                'amount' => $monthlyPrincipal + $monthlyInterest,
                'due_date' => now()->addMonths($i),
                'principal' => $monthlyPrincipal,
                'interest' => $monthlyInterest,
                'status' => 'pending',
            ]);
        }

        $loan->user->notifications()->create([
            'title' => 'เงินกู้ถูกเบิกแล้ว',
            'message' => "เงินกู้จำนวน {$approvedAmount} บาท ถูกเบิกแล้ว กำหนดชำระงวดแรก {$terms} งวด",
            'type' => 'loan_status',
        ]);

        return back()->with('success', 'เบิกเงินสำเร็จ สร้างงวดชำระแล้ว');
    }
}
