<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoanPayment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = LoanPayment::with(['loan.user', 'loan.loanType']);

        if ($request->has('status') && $request->status !== '') {
            $query->where('slip_status', $request->status);
        }

        $payments = $query->latest('due_date')->paginate(20);

        return view('admin.payments.index', compact('payments'));
    }

    public function show(LoanPayment $payment)
    {
        $payment->load(['loan.user', 'loan.loanType']);

        return view('admin.payments.show', compact('payment'));
    }

    public function verify(LoanPayment $payment)
    {
        if ($payment->slip_status !== 'pending') {
            return back()->with('error', 'สลิปนี้ไม่ได้อยู่ในสถานะรอตรวจสอบ');
        }

        $payment->update([
            'slip_status' => 'verified',
            'verified_by' => auth()->id(),
            'status' => 'paid',
            'paid_date' => now(),
        ]);

        $payment->loan->user->notifications()->create([
            'title' => 'การชำระหนี้ได้รับการยืนยัน',
            'message' => "การชำระหนี้งวดวันที่ {$payment->due_date->format('d/m/Y')} ได้รับการยืนยันแล้ว",
            'type' => 'general',
        ]);

        return back()->with('success', 'ยืนยันสลิปสำเร็จ');
    }

    public function reject(LoanPayment $payment)
    {
        if ($payment->slip_status !== 'pending') {
            return back()->with('error', 'สลิปนี้ไม่ได้อยู่ในสถานะรอตรวจสอบ');
        }

        $payment->update([
            'slip_status' => 'rejected',
            'verified_by' => auth()->id(),
        ]);

        $payment->loan->user->notifications()->create([
            'title' => 'สลิปการชำระหนี้ถูกปฏิเสธ',
            'message' => "สลิปการชำระหนี้งวดวันที่ {$payment->due_date->format('d/m/Y')} ถูกปฏิเสธ กรุณาส่งใหม่",
            'type' => 'general',
        ]);

        return back()->with('success', 'ปฏิเสธสลิปสำเร็จ');
    }
}
