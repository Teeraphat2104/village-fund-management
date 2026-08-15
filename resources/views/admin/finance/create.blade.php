@extends('layouts.app')

@section('title', 'บันทึกรายการใหม่')
@section('header', 'บันทึกรายการใหม่')

@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-[20px] p-6">
        <form method="POST" action="{{ route('admin.finance.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-blue-600 mb-2 font-display">ประเภทรายการ</label>
                <div class="flex gap-4">
                    <label class="flex items-center font-display">
                        <input type="radio" name="type" value="income" {{ old('type') === 'income' ? 'checked' : '' }} required
                               class="mr-2">
                        <span>รายรับ</span>
                    </label>
                    <label class="flex items-center font-display">
                        <input type="radio" name="type" value="expense" {{ old('type') === 'expense' ? 'checked' : '' }}
                               class="mr-2">
                        <span>รายจ่าย</span>
                    </label>
                </div>
                @error('type')
                    <p class="text-danger text-sm mt-1 font-display">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="category" class="block text-sm font-medium text-blue-600 mb-1 font-display">หมวดหมู่</label>
                <input type="text" name="category" id="category" value="{{ old('category') }}" required
                       class="w-full bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 font-display @error('category') border-danger @enderror"
                       placeholder="เช่น เงินสัจจะ, ดอกเบี้ย, ค่าใช้จ่าย">
                @error('category')
                    <p class="text-danger text-sm mt-1 font-display">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="amount" class="block text-sm font-medium text-blue-600 mb-1 font-display">จำนวนเงิน (บาท)</label>
                <input type="number" name="amount" id="amount" value="{{ old('amount') }}" required min="1" step="0.01"
                       class="w-full bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 font-display @error('amount') border-danger @enderror">
                @error('amount')
                    <p class="text-danger text-sm mt-1 font-display">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-blue-600 mb-1 font-display">รายละเอียด</label>
                <textarea name="description" id="description" rows="2"
                          class="w-full bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 font-display">{{ old('description') }}</textarea>
            </div>

            <div class="mb-6">
                <label for="transaction_date" class="block text-sm font-medium text-blue-600 mb-1 font-display">วันที่ทำรายการ</label>
                <input type="date" name="transaction_date" id="transaction_date" value="{{ old('transaction_date', now()->format('Y-m-d')) }}" required
                       class="w-full bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 font-display @error('transaction_date') border-danger @enderror">
                @error('transaction_date')
                    <p class="text-danger text-sm mt-1 font-display">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:opacity-90 transition font-display">
                    บันทึกรายการ
                </button>
                <a href="{{ route('admin.finance.index') }}" class="bg-white text-blue-600 border border-border py-2 px-4 rounded-[12px] hover:opacity-90 transition font-display">
                    ยกเลิก
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
