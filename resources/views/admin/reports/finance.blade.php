@extends('layouts.app')

@section('title', 'รายงานบัญชี')
@section('header', 'รายงานบัญชีกองทุน')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-[20px] p-6">
        <p class="text-sm text-text-muted">รายรับทั้งหมด</p>
        <p class="text-2xl font-semibold text-blue-500">{{ number_format($totalIncome, 2) }} บาท</p>
    </div>
    <div class="bg-white rounded-[20px] p-6">
        <p class="text-sm text-text-muted">รายจ่ายทั้งหมด</p>
        <p class="text-2xl font-semibold text-danger">{{ number_format($totalExpense, 2) }} บาท</p>
    </div>
    <div class="bg-white rounded-[20px] p-6">
        <p class="text-sm text-text-muted">กำไรสุทธิ</p>
        <p class="text-2xl font-semibold {{ ($totalIncome - $totalExpense) >= 0 ? 'text-blue-500' : 'text-danger' }}">
            {{ number_format($totalIncome - $totalExpense, 2) }} บาท
        </p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Income by Month -->
    <div class="bg-white rounded-[20px] overflow-hidden">
        <div class="p-4 border-b border-border">
            <h3 class="font-semibold text-blue-600 font-display">รายรับรายเดือน</h3>
        </div>
        <table class="min-w-full">
            <thead class="bg-slate-50 border-b border-border">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">เดือน</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">จำนวนเงิน</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @forelse($incomeByMonth as $item)
                    <tr class="border-b border-border">
                        <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $item->month }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-blue-500">{{ number_format($item->total, 2) }} บาท</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-center text-text-muted">ยังไม่มีข้อมูล</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Expense by Month -->
    <div class="bg-white rounded-[20px] overflow-hidden">
        <div class="p-4 border-b border-border">
            <h3 class="font-semibold text-blue-600 font-display">รายจ่ายรายเดือน</h3>
        </div>
        <table class="min-w-full">
            <thead class="bg-slate-50 border-b border-border">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">เดือน</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">จำนวนเงิน</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @forelse($expenseByMonth as $item)
                    <tr class="border-b border-border">
                        <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $item->month }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-danger">{{ number_format($item->total, 2) }} บาท</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-center text-text-muted">ยังไม่มีข้อมูล</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection