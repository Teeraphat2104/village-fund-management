<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\LoanPayment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = LoanPayment::whereHas('loan', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
            ->with('loan')
            ->latest('due_date')
            ->paginate(10);

        return view('member.payments.index', compact('payments'));
    }

    public function create(LoanPayment $payment)
    {
        if ($payment->loan->user_id !== auth()->id()) {
            abort(403);
        }

        if ($payment->status === 'paid') {
            return back()->with('error', 'งวดนี้ชำระแล้ว');
        }

        return view('member.payments.create', ['payment' => $payment]);
    }

    public function store(Request $request, LoanPayment $payment)
    {
        if ($payment->loan->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'slip' => 'required|image|max:5120',
        ]);

        $slipPath = $request->file('slip')->store('slips/payments', 'public');

        $payment->update([
            'slip_path' => $slipPath,
            'slip_status' => 'pending',
        ]);

        return redirect()->route('member.payments.index')
            ->with('success', 'ส่งสลิปชำระหนี้สำเร็จ รอการตรวจสอบ');
    }

    public function show(LoanPayment $payment)
    {
        if ($payment->loan->user_id !== auth()->id()) {
            abort(403);
        }

        $payment->load('loan');

        return view('member.payments.show', compact('payment'));
    }
}
