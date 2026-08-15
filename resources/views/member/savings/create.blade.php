@extends('layouts.app')

@section('title', 'ส่งสลิปเงินสัจจะ')
@section('header', 'ส่งสลิปเงินสัจจะ')

@section('content')
<div class="max-w-lg">
    @if($existingSaving)
        <div class="bg-ochre/15 border border-ochre/30 text-ochre px-4 py-3 rounded-[12px] mb-4">
            คุณได้ส่งสลิปเงินสัจจะเดือน {{ $currentMonth }} แล้ว สถานะ:
            {{ $existingSaving->status === 'pending' ? 'รอตรวจสอบ' : ($existingSaving->status === 'approved' ? 'อนุมัติแล้ว' : 'ถูกปฏิเสธ') }}
        </div>
    @endif

    <div class="bg-white rounded-[20px] p-6">
        <form method="POST" action="{{ route('member.savings.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="month" class="block text-sm font-medium text-blue-600 mb-1">เดือนที่ฝาก</label>
                <input type="month" name="month" id="month" value="{{ old('month', $currentMonth) }}" required
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:ring-2 focus:ring-blue-400/40 focus:outline-none @error('month') border-danger @enderror">
                @error('month')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="amount" class="block text-sm font-medium text-blue-600 mb-1">จำนวนเงิน (บาท)</label>
                <input type="number" name="amount" id="amount" value="{{ old('amount') }}" required min="1" step="0.01"
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:ring-2 focus:ring-blue-400/40 focus:outline-none @error('amount') border-danger @enderror">
                @error('amount')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="slip" class="block text-sm font-medium text-blue-600 mb-1">สลิปการโอนเงิน</label>
                <input type="file" name="slip" id="slip" required accept="image/*"
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:ring-2 focus:ring-blue-400/40 focus:outline-none @error('slip') border-danger @enderror">
                @error('slip')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-text-muted mt-1">รองรับไฟล์ JPG, PNG ขนาดไม่เกิน 5MB</p>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:bg-blue-600/90 transition">
                    ส่งสลิป
                </button>
                <a href="{{ route('member.savings.index') }}" class="bg-white text-blue-600 border border-border py-2 px-4 rounded-[12px] hover:bg-slate-50 transition">
                    ยกเลิก
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
