@extends('layouts.app')

@section('title', 'ขอกู้เงินใหม่')
@section('header', 'ขอกู้เงินใหม่')

@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-[20px] p-6">
        <form method="POST" action="{{ route('member.loans.store') }}">
            @csrf

            <div class="mb-4">
                <label for="loan_type_id" class="block text-sm font-medium text-blue-600 mb-1">ประเภทเงินกู้</label>
                <select name="loan_type_id" id="loan_type_id" required
                        class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('loan_type_id') border-danger @enderror">
                    <option value="">-- เลือกประเภทเงินกู้ --</option>
                    @foreach($loanTypes as $type)
                        <option value="{{ $type->id }}" {{ old('loan_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }} (สูงสุด {{ number_format($type->max_amount, 2) }} บาท)
                        </option>
                    @endforeach
                </select>
                @error('loan_type_id')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="amount" class="block text-sm font-medium text-blue-600 mb-1">จำนวนเงินที่ต้องการกู้ (บาท)</label>
                <input type="number" name="amount" id="amount" value="{{ old('amount') }}" required min="1" step="0.01"
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('amount') border-danger @enderror">
                @error('amount')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="terms" class="block text-sm font-medium text-blue-600 mb-1">จำนวนงวดที่ต้องการชำระ</label>
                <input type="number" name="terms" id="terms" value="{{ old('terms') }}" required min="1"
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('terms') border-danger @enderror">
                @error('terms')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="purpose" class="block text-sm font-medium text-blue-600 mb-1">วัตถุประสงค์ในการกู้</label>
                <textarea name="purpose" id="purpose" rows="3" required
                          class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('purpose') border-danger @enderror">{{ old('purpose') }}</textarea>
                @error('purpose')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:opacity-90 transition">
                    ส่งคำขอกู้
                </button>
                <a href="{{ route('member.loans.index') }}" class="bg-white text-blue-600 border border-border py-2 px-4 rounded-[12px] hover:opacity-80 transition">
                    ยกเลิก
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
