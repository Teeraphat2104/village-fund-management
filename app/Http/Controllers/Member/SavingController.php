<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MemberSaving;
use Illuminate\Http\Request;

class SavingController extends Controller
{
    public function index(Request $request)
    {
        $savings = $request->user()->savings()
            ->latest()
            ->paginate(10);

        return view('member.savings.index', compact('savings'));
    }

    public function create()
    {
        $currentMonth = now()->format('Y-m');
        $existingSaving = auth()->user()->savings()
            ->where('month', $currentMonth)
            ->first();

        return view('member.savings.create', compact('currentMonth', 'existingSaving'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'month' => 'required|string|date_format:Y-m',
            'slip' => 'required|image|max:5120',
        ]);

        $existingSaving = auth()->user()->savings()
            ->where('month', $request->month)
            ->first();

        if ($existingSaving) {
            return back()->withErrors([
                'month' => 'คุณได้ส่งสลิปเงินสัจจะเดือนนี้แล้ว',
            ]);
        }

        $slipPath = $request->file('slip')->store('slips/savings', 'public');

        auth()->user()->savings()->create([
            'amount' => $request->amount,
            'month' => $request->month,
            'slip_path' => $slipPath,
            'status' => 'pending',
        ]);

        return redirect()->route('member.savings.index')
            ->with('success', 'ส่งสลิปเงินสัจจะสำเร็จ รอการตรวจสอบ');
    }

    public function show(MemberSaving $saving)
    {
        if ($saving->user_id !== auth()->id()) {
            abort(403);
        }

        return view('member.savings.show', ['saving' => $saving]);
    }
}
