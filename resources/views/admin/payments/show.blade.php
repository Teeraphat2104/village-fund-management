@extends('layouts.app')

@section('title', 'รายละเอียดสลิป')
@section('header', 'รายละเอียดสลิปการชำระหนี้')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-[20px] p-6 mb-6">
        <h3 class="font-semibold text-blue-600 mb-4">รายละเอียดการชำระ</h3>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-sm text-text-muted">ผู้ชำระ</p>
                <p class="font-medium text-blue-600">{{ $payment->loan->user->name }}</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">วันครบกำหนด</p>
                <p class="font-medium text-blue-600">{{ $payment->due_date->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">ยอดชำระ</p>
                <p class="font-medium text-lg text-blue-600">{{ number_format($payment->amount, 2) }} บาท</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">สถานะสลิป</p>
                <span class="px-2 py-1 text-xs rounded-full
                    {{ $payment->slip_status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                    {{ $payment->slip_status === 'verified' ? 'bg-green-100 text-blue-500' : '' }}
                    {{ $payment->slip_status === 'rejected' ? 'bg-danger/15 text-danger' : '' }}
                ">
                    {{ $payment->slip_status === 'pending' ? 'รอตรวจสอบ' : ($payment->slip_status === 'verified' ? 'ยืนยันแล้ว' : 'ถูกปฏิเสธ') }}
                </span>
            </div>
        </div>

        @if($payment->slip_path)
            <div class="mb-4">
                <p class="text-sm text-text-muted mb-2">สลิปการโอนเงิน</p>
                <img src="{{ asset('storage/' . $payment->slip_path) }}" alt="สลิป" class="max-w-full rounded-[12px] border border-border">
            </div>
        @endif

        @if($payment->slip_status === 'pending')
            <div class="flex gap-4">
                <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                    @csrf
                    <button type="submit" class="bg-blue-500 text-white py-2 px-4 rounded-[12px] hover:opacity-90">
                        ยืนยันสลิป
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                    @csrf
                    <button type="submit" class="bg-danger text-white py-2 px-4 rounded-[12px] hover:opacity-90">
                        ปฏิเสธสลิป
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
