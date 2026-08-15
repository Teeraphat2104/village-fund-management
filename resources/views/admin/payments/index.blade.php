@extends('layouts.app')

@section('title', 'ตรวจสอบสลิป')
@section('header', 'ตรวจสอบสลิปการชำระหนี้')

@section('content')
<div class="mb-4">
    <form method="GET" action="{{ route('admin.payments.index') }}" class="flex gap-2">
        <select name="status" class="bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 focus:outline-none">
            <option value="">ทุกสถานะ</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>รอตรวจสอบ</option>
            <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>ยืนยันแล้ว</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>ถูกปฏิเสธ</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-[12px] hover:opacity-90">ค้นหา</button>
    </form>
</div>

<div class="bg-white rounded-[20px] overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-slate-50 border-b border-border">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ผู้ชำระ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">วันครบกำหนด</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ยอดชำระ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">สถานะสลิป</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">การดำเนินการ</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-border">
            @forelse($payments as $payment)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('admin.payments.show', $payment) }}" class="text-blue-600 hover:underline">
                            {{ $payment->loan->user->name }}
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $payment->due_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ number_format($payment->amount, 2) }} บาท</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $payment->slip_status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                            {{ $payment->slip_status === 'verified' ? 'bg-green-100 text-blue-500' : '' }}
                            {{ $payment->slip_status === 'rejected' ? 'bg-danger/15 text-danger' : '' }}
                        ">
                            {{ $payment->slip_status === 'pending' ? 'รอตรวจสอบ' : ($payment->slip_status === 'verified' ? 'ยืนยันแล้ว' : 'ถูกปฏิเสธ') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if($payment->slip_status === 'pending')
                            <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-blue-500 hover:underline">ยืนยัน</button>
                            </form>
                            <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="inline ml-2">
                                @csrf
                                <button type="submit" class="text-danger hover:underline">ปฏิเสธ</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-text-muted">ไม่พบรายการ</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">
        {{ $payments->withQueryString()->links() }}
    </div>
</div>
@endsection
