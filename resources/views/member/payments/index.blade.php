@extends('layouts.app')

@section('title', 'ชำระหนี้')
@section('header', 'รายการชำระหนี้')

@section('content')
<div class="bg-white rounded-[20px] overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">งวดที่</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">วันครบกำหนด</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">ยอดชำระ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">สถานะ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">การดำเนินการ</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y border-border">
            @forelse($payments as $payment)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $payment->loan->payments->pluck('id')->search($payment->id) + 1 }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $payment->due_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ number_format($payment->amount, 2) }} บาท</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $payment->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                            {{ $payment->status === 'paid' ? 'bg-green-100 text-blue-500' : '' }}
                            {{ $payment->status === 'overdue' ? 'bg-danger/15 text-danger' : '' }}
                        ">
                            {{ $payment->status_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($payment->status === 'pending' || $payment->status === 'overdue')
                            @if($payment->slip_status === 'pending')
                                <span class="text-ochre text-sm">ส่งสลิปแล้ว รอตรวจสอบ</span>
                            @elseif($payment->slip_status === 'rejected')
                                <a href="{{ route('member.payments.create', $payment) }}" class="text-danger hover:underline text-sm">
                                    ส่งสลิปใหม่
                                </a>
                            @else
                                <a href="{{ route('member.payments.create', $payment) }}" class="text-blue-600 hover:underline text-sm">
                                    ส่งสลิป
                                </a>
                            @endif
                        @else
                            <span class="text-blue-500 text-sm">ชำระแล้ว</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-text-muted">ยังไม่มีรายการชำระหนี้</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">
        {{ $payments->links() }}
    </div>
</div>
@endsection
