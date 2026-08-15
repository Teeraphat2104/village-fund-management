@extends('layouts.app')

@section('title', 'รายละเอียดรายการ')
@section('header', 'รายละเอียดรายการบัญชี')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-[20px] p-6">
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-sm text-text-muted font-display">วันที่ทำรายการ</p>
                <p class="font-medium font-display">{{ $transaction->transaction_date->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-text-muted font-display">ประเภท</p>
                <span class="px-2 py-1 text-xs rounded-full font-display {{ $transaction->isIncome() ? 'bg-blue-100 text-blue-500' : 'bg-danger/20 text-danger' }}">
                    {{ $transaction->type_label }}
                </span>
            </div>
            <div>
                <p class="text-sm text-text-muted font-display">หมวดหมู่</p>
                <p class="font-medium font-display">{{ $transaction->category }}</p>
            </div>
            <div>
                <p class="text-sm text-text-muted font-display">จำนวนเงิน</p>
                <p class="font-medium text-lg font-display {{ $transaction->isIncome() ? 'text-blue-500' : 'text-danger' }}">
                    {{ $transaction->isIncome() ? '+' : '-' }}{{ number_format($transaction->amount, 2) }} บาท
                </p>
            </div>
            <div>
                <p class="text-sm text-text-muted font-display">บันทึกโดย</p>
                <p class="font-medium font-display">{{ $transaction->recorder->name }}</p>
            </div>
        </div>

        @if($transaction->description)
            <div class="mb-4">
                <p class="text-sm text-text-muted font-display">รายละเอียด</p>
                <p class="text-blue-600 font-display">{{ $transaction->description }}</p>
            </div>
        @endif

        <div class="flex gap-4">
            <form method="POST" action="{{ route('admin.finance.destroy', $transaction) }}"
                  onsubmit="return confirm('คุณต้องการลบรายการนี้ใช่หรือไม่?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-danger text-white py-2 px-4 rounded-[12px] hover:opacity-90 font-display">
                    ลบรายการ
                </button>
            </form>
            <a href="{{ route('admin.finance.index') }}" class="bg-white text-blue-600 border border-border py-2 px-4 rounded-[12px] hover:opacity-90 font-display">
                กลับ
            </a>
        </div>
    </div>
</div>
@endsection
