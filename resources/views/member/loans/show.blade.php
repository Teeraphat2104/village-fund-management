@extends('layouts.app')

@section('title', 'รายละเอียดเงินกู้')
@section('header', 'รายละเอียดเงินกู้')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-[20px] p-6 mb-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-lg font-semibold text-blue-600">{{ $loan->loanType->name }}</h3>
                <p class="text-text-muted">วันที่ทำรายการ: {{ $loan->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <span class="px-3 py-1 text-sm rounded-full
                {{ $loan->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                {{ $loan->status === 'under_review' ? 'bg-green-100 text-blue-500' : '' }}
                {{ $loan->status === 'approved' ? 'bg-green-100 text-blue-500' : '' }}
                {{ $loan->status === 'rejected' ? 'bg-danger/15 text-danger' : '' }}
                {{ $loan->status === 'disbursed' ? 'bg-blue-100 text-blue-600' : '' }}
            ">
                {{ $loan->status_label }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-sm text-text-muted">จำนวนเงินที่ขอกู้</p>
                <p class="text-xl font-semibold">{{ number_format($loan->amount, 2) }} บาท</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">จำนวนงวด</p>
                <p class="text-xl font-semibold">{{ $loan->terms }} งวด</p>
            </div>
        </div>

        @if($loan->approved_amount)
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-sm text-text-muted">วงเงินที่อนุมัติ</p>
                    <p class="text-xl font-semibold text-blue-500">{{ number_format($loan->approved_amount, 2) }} บาท</p>
                </div>
                <div>
                    <p class="text-sm text-text-muted">ยอดชำระแล้ว</p>
                    <p class="text-xl font-semibold text-blue-600">{{ number_format($loan->paid_amount, 2) }} บาท</p>
                </div>
            </div>
        @endif

        <div class="mb-4">
            <p class="text-sm text-text-muted">วัตถุประสงค์</p>
            <p class="text-blue-600">{{ $loan->purpose }}</p>
        </div>

        @if($loan->rejection_reason)
            <div class="bg-danger/10 border border-danger/20 rounded-[12px] p-4">
                <p class="text-sm text-danger font-medium">เหตุผลที่ไม่อนุมัติ</p>
                <p class="text-danger">{{ $loan->rejection_reason }}</p>
            </div>
        @endif
    </div>

    @if($loan->payments->isNotEmpty())
        <div class="bg-white rounded-[20px] overflow-hidden">
            <div class="p-4 border-b border-border">
                <h3 class="font-semibold text-blue-600">กำหนดการชำระหนี้</h3>
            </div>
            <table class="min-w-full divide-y divide-border">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">งวดที่</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">วันครบกำหนด</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">เงินต้น</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">ดอกเบี้ย</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">ยอดชำระ</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">สถานะ</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-border">
                    @foreach($loan->payments as $index => $payment)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $payment->due_date->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ number_format($payment->principal, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ number_format($payment->interest, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ number_format($payment->amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full
                                    {{ $payment->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                                    {{ $payment->status === 'paid' ? 'bg-green-100 text-blue-500' : '' }}
                                    {{ $payment->status === 'overdue' ? 'bg-danger/15 text-danger' : '' }}
                                ">
                                    {{ $payment->status_label }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
