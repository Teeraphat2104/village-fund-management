@extends('layouts.app')

@section('title', 'แดชบอร์ด - ผู้ดูแล')
@section('header', 'แดชบอร์ดผู้ดูแลระบบ')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Members -->
    <div class="bg-white rounded-[20px] p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-blue-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-text-muted">สมาชิกทั้งหมด</p>
                <p class="text-2xl font-semibold text-blue-600">{{ $totalMembers }}</p>
                <p class="text-xs text-blue-500">{{ $activeMembers }} ราย active</p>
            </div>
        </div>
    </div>

    <!-- Total Savings -->
    <div class="bg-white rounded-[20px] p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-blue-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-text-muted">เงินสัจจะสะสม</p>
                <p class="text-2xl font-semibold text-blue-600">{{ number_format($totalSavings, 2) }}</p>
            </div>
        </div>
    </div>

    <!-- Total Loans -->
    <div class="bg-white rounded-[20px] p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-ochre/15 text-ochre">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-text-muted">เงินกู้คงเหลือ</p>
                <p class="text-2xl font-semibold text-blue-600">{{ number_format($totalLoans, 2) }}</p>
            </div>
        </div>
    </div>

    <!-- Pending Items -->
    <div class="bg-white rounded-[20px] p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-ochre/15 text-ochre">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-text-muted">รอตรวจสอบ</p>
                <p class="text-2xl font-semibold text-blue-600">{{ $pendingLoans + $pendingPayments + $pendingSavings + $pendingMembers }}</p>
                <p class="text-xs text-text-muted">เงินกู้ {{ $pendingLoans }} | สลิป {{ $pendingPayments }} | สัจจะ {{ $pendingSavings }} | สมาชิก {{ $pendingMembers }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Income/Expense This Month -->
    <div class="bg-white rounded-[20px] p-6">
        <h3 class="font-semibold text-blue-600 mb-4">รายรับ-รายจ่ายเดือนนี้</h3>
        <div class="grid grid-cols-2 gap-4">
            <div class="text-center p-4 bg-sage/10 rounded-[12px]">
                <p class="text-sm text-text-muted">รายรับ</p>
                <p class="text-xl font-semibold text-blue-500">{{ number_format($incomeThisMonth, 2) }} บาท</p>
            </div>
            <div class="text-center p-4 bg-danger/10 rounded-[12px]">
                <p class="text-sm text-text-muted">รายจ่าย</p>
                <p class="text-xl font-semibold text-danger">{{ number_format($expenseThisMonth, 2) }} บาท</p>
            </div>
        </div>
    </div>

    <!-- Overdue Payments -->
    <div class="bg-white rounded-[20px] p-6">
        <h3 class="font-semibold text-blue-600 mb-4">สถิติค้างชำระ</h3>
        <div class="text-center p-4 {{ $overduePayments > 0 ? 'bg-danger/10' : 'bg-sage/10' }} rounded-[12px]">
            <p class="text-sm text-text-muted">งวดค้างชำระ</p>
            <p class="text-3xl font-semibold {{ $overduePayments > 0 ? 'text-danger' : 'text-blue-500' }}">{{ $overduePayments }}</p>
        </div>
    </div>
</div>

<!-- Recent Loans -->
<div class="bg-white rounded-[20px] overflow-hidden">
    <div class="p-4 border-b border-border">
        <h3 class="font-semibold text-blue-600">คำขอกู้ล่าสุด</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ผู้กู้</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ประเภท</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">จำนวนเงิน</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">สถานะ</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">วันที่</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($recentLoans as $loan)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $loan->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $loan->loanType->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ number_format($loan->amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $loan->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                                {{ $loan->status === 'approved' ? 'bg-green-100 text-blue-500' : '' }}
                                {{ $loan->status === 'rejected' ? 'bg-danger/15 text-danger' : '' }}
                                {{ $loan->status === 'disbursed' ? 'bg-blue-100 text-blue-600' : '' }}
                            ">
                                {{ $loan->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-muted">
                            {{ $loan->created_at->format('d/m/Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-text-muted">ยังไม่มีคำขอกู้</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
