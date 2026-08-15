@extends('layouts.app')

@section('title', 'รายงานการชำระหนี้')
@section('header', 'รายงานการชำระหนี้')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-[20px] p-6">
        <h3 class="font-semibold text-blue-600 font-display mb-4">อัตราหนี้เสีย (NPL)</h3>
        <p class="text-3xl font-semibold {{ $nplRate > 5 ? 'text-danger' : 'text-blue-500' }}">
            {{ number_format($nplRate, 2) }}%
        </p>
        <p class="text-sm text-text-muted mt-2">{{ $nplRate > 5 ? 'อัตราหนี้เสียสูง ควรเร่งติดตาม' : 'อัตราหนี้เสียอยู่ในเกณฑ์ปกติ' }}</p>
    </div>
</div>

<div class="bg-white rounded-[20px] overflow-hidden mb-6">
    <div class="p-4 border-b border-border">
        <h3 class="font-semibold text-blue-600 font-display">ยอดชำระหนี้รายเดือน</h3>
    </div>
    <table class="min-w-full">
        <thead class="bg-slate-50 border-b border-border">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">เดือน</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ยอดชำระ</th>
            </tr>
        </thead>
        <tbody class="bg-white">
            @forelse($paymentsByMonth as $item)
                <tr class="border-b border-border">
                    <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $item->month }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ number_format($item->total, 2) }} บาท</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="px-6 py-4 text-center text-text-muted">ยังไม่มีข้อมูล</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($overduePayments->isNotEmpty())
    <div class="bg-white rounded-[20px] overflow-hidden">
        <div class="p-4 border-b border-border">
            <h3 class="font-semibold text-blue-600 font-display">รายการค้างชำระ</h3>
        </div>
        <table class="min-w-full">
            <thead class="bg-slate-50 border-b border-border">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ผู้กู้</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">วันครบกำหนด</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ยอดค้างชำระ</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @foreach($overduePayments as $payment)
                    <tr class="border-b border-border">
                        <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $payment->loan->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $payment->due_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-danger">{{ number_format($payment->amount, 2) }} บาท</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection