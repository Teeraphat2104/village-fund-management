<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FundTransaction;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $query = FundTransaction::with('recorder');

        if ($request->has('type') && $request->type !== '') {
            $query->where('type', $request->type);
        }

        if ($request->has('from_date') && $request->from_date !== '') {
            $query->where('transaction_date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date !== '') {
            $query->where('transaction_date', '<=', $request->to_date);
        }

        $transactions = $query->latest('transaction_date')->paginate(20);

        $totalIncome = FundTransaction::where('type', 'income')->sum('amount');
        $totalExpense = FundTransaction::where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        return view('admin.finance.index', compact('transactions', 'totalIncome', 'totalExpense', 'balance'));
    }

    public function create()
    {
        return view('admin.finance.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string',
            'transaction_date' => 'required|date',
        ]);

        FundTransaction::create([
            'type' => $request->type,
            'category' => $request->category,
            'amount' => $request->amount,
            'description' => $request->description,
            'transaction_date' => $request->transaction_date,
            'recorded_by' => auth()->id(),
        ]);

        return redirect()->route('admin.finance.index')
            ->with('success', 'บันทึกรายการสำเร็จ');
    }

    public function show(FundTransaction $transaction)
    {
        $transaction->load('recorder');

        return view('admin.finance.show', compact('transaction'));
    }

    public function destroy(FundTransaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('admin.finance.index')
            ->with('success', 'ลบรายการสำเร็จ');
    }
}
