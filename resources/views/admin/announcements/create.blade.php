@extends('layouts.app')

@section('title', 'สร้างประกาศใหม่')
@section('header', 'สร้างประกาศใหม่')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-[20px] p-6">
        <form method="POST" action="{{ route('admin.announcements.store') }}">
            @csrf

            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-blue-600 mb-1 font-display">หัวข้อ</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                       class="w-full bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 font-display @error('title') border-danger @enderror">
                @error('title')
                    <p class="text-danger text-sm mt-1 font-display">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="content" class="block text-sm font-medium text-blue-600 mb-1 font-display">เนื้อหา</label>
                <textarea name="content" id="content" rows="6" required
                          class="w-full bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 font-display @error('content') border-danger @enderror">{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-danger text-sm mt-1 font-display">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="flex items-center font-display">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') === '1' ? 'checked' : '' }}
                           class="mr-2 rounded border-border text-blue-600 focus:ring-blue-400/40">
                    <span class="text-sm text-blue-600">เปิดใช้งานประกาศนี้</span>
                </label>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:opacity-90 transition font-display">
                    สร้างประกาศ
                </button>
                <a href="{{ route('admin.announcements.index') }}" class="bg-white text-blue-600 border border-border py-2 px-4 rounded-[12px] hover:opacity-90 transition font-display">
                    ยกเลิก
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
