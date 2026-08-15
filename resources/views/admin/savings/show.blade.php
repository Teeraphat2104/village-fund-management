@extends('layouts.app')

@section('title', 'รายละเอียดเงินสัจจะ')
@section('header', 'รายละเอียดสลิปเงินสัจจะ')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-[20px] p-6 mb-6">
        <h3 class="font-semibold text-blue-600 mb-4">รายละเอียดเงินสัจจะ</h3>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-sm text-text-muted">สมาชิก</p>
                <p class="font-medium text-blue-600">{{ $saving->user->name }}</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">เดือนที่ฝาก</p>
                <p class="font-medium text-blue-600">{{ $saving->month }}</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">จำนวนเงิน</p>
                <p class="font-medium text-lg text-blue-600">{{ number_format($saving->amount, 2) }} บาท</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">สถานะ</p>
                <span class="px-2 py-1 text-xs rounded-full
                    {{ $saving->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                    {{ $saving->status === 'approved' ? 'bg-green-100 text-blue-500' : '' }}
                    {{ $saving->status === 'rejected' ? 'bg-danger/15 text-danger' : '' }}
                ">
                    {{ $saving->status === 'pending' ? 'รอตรวจสอบ' : ($saving->status === 'approved' ? 'อนุมัติแล้ว' : 'ถูกปฏิเสธ') }}
                </span>
            </div>
        </div>

        @if($saving->slip_path)
            <div class="mb-4">
                <p class="text-sm text-text-muted mb-2">สลิปการโอนเงิน</p>
                <img src="{{ asset('storage/' . $saving->slip_path) }}" alt="สลิป" class="max-w-full rounded-[12px] border border-border">
            </div>
        @endif

        @if($saving->status === 'pending')
            <div class="flex gap-4">
                <form method="POST" action="{{ route('admin.savings.approve', $saving) }}">
                    @csrf
                    <button type="submit" class="bg-blue-500 text-white py-2 px-4 rounded-[12px] hover:opacity-90">
                        อนุมัติ
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.savings.reject', $saving) }}">
                    @csrf
                    <button type="submit" class="bg-danger text-white py-2 px-4 rounded-[12px] hover:opacity-90">
                        ปฏิเสธ
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
