@extends('layouts.app')

@section('title', 'ส่งสลิปชำระหนี้')
@section('header', 'ส่งสลิปชำระหนี้')

@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-[20px] p-6 mb-6">
        <h3 class="font-display font-semibold text-blue-600 mb-4">รายละเอียดงวดที่ต้องชำระ</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-text-muted">วันครบกำหนด</p>
                <p class="font-medium text-blue-600">{{ $payment->due_date->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">ยอดชำระ</p>
                <p class="font-medium text-lg text-blue-600">{{ number_format($payment->amount, 2) }} บาท</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">เงินต้น</p>
                <p class="font-medium text-blue-600">{{ number_format($payment->principal, 2) }} บาท</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">ดอกเบี้ย</p>
                <p class="font-medium text-blue-600">{{ number_format($payment->interest, 2) }} บาท</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[20px] p-6">
        <form method="POST" action="{{ route('member.payments.store', $payment) }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-6">
                <label for="slip" class="block text-sm font-medium text-blue-600 mb-1">สลิปการโอนเงิน</label>
                <input type="file" name="slip" id="slip" required accept="image/*"
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:ring-2 focus:ring-blue-400/40 @error('slip') border-danger @enderror">
                @error('slip')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-text-muted mt-1">รองรับไฟล์ JPG, PNG ขนาดไม่เกิน 5MB</p>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:opacity-90 transition">
                    ส่งสลิป
                </button>
                <a href="{{ route('member.payments.index') }}" class="bg-white text-blue-600 border border-border py-2 px-4 rounded-[12px] hover:bg-slate-50 transition">
                    ยกเลิก
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
