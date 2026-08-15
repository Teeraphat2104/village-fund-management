@extends('layouts.app')

@section('title', 'บัญชีกองทุน')
@section('header', 'จัดการบัญชีกองทุน')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-[20px] p-6">
        <p class="text-sm text-text-muted font-display">รายรับทั้งหมด</p>
        <p class="text-2xl font-semibold text-blue-500 font-display">{{ number_format($totalIncome, 2) }} บาท</p>
    </div>
    <div class="bg-white rounded-[20px] p-6">
        <p class="text-sm text-text-muted font-display">รายจ่ายทั้งหมด</p>
        <p class="text-2xl font-semibold text-danger font-display">{{ number_format($totalExpense, 2) }} บาท</p>
    </div>
    <div class="bg-white rounded-[20px] p-6">
        <p class="text-sm text-text-muted font-display">ยอดเงินคงเหลือ</p>
        <p class="text-2xl font-semibold text-ochre font-display">{{ number_format($balance, 2) }} บาท</p>
    </div>
</div>

<div class="mb-4">
    <a href="{{ route('admin.finance.create') }}" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:opacity-90 transition font-display">
        บันทึกรายการใหม่
    </a>
</div>

<div class="mb-4">
    <form method="GET" action="{{ route('admin.finance.index') }}" class="flex gap-2 flex-wrap">
        <select name="type" class="bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 font-display">
            <option value="">ทุกประเภท</option>
            <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>รายรับ</option>
            <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>รายจ่าย</option>
        </select>
        <input type="date" name="from_date" value="{{ request('from_date') }}" class="bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 font-display">
        <span class="py-2 text-text-muted font-display">ถึง</span>
        <input type="date" name="to_date" value="{{ request('to_date') }}" class="bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 font-display">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-[12px] hover:opacity-90 font-display">ค้นหา</button>
    </form>
</div>

<div class="bg-white rounded-[20px] overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted border-b border-border font-display">วันที่</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted border-b border-border font-display">ประเภท</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted border-b border-border font-display">หมวดหมู่</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted border-b border-border font-display">จำนวนเงิน</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted border-b border-border font-display">บันทึกโดย</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border">
            @forelse($transactions as $transaction)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap font-display">{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full font-display {{ $transaction->isIncome() ? 'bg-blue-100 text-blue-500' : 'bg-danger/20 text-danger' }}">
                            {{ $transaction->type_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap font-display">{{ $transaction->category }}</td>
                    <td class="px-6 py-4 whitespace-nowrap font-display {{ $transaction->isIncome() ? 'text-blue-500' : 'text-danger' }}">
                        {{ $transaction->isIncome() ? '+' : '-' }}{{ number_format($transaction->amount, 2) }} บาท
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap font-display">{{ $transaction->recorder->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-text-muted font-display">ไม่พบรายการ</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">
        {{ $transactions->withQueryString()->links() }}
    </div>
</div>
@endsection
