@extends('layouts.app')

@section('title', 'ข้อมูลส่วนตัว')
@section('header', 'ข้อมูลส่วนตัว')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-[20px] p-6 mb-6">
        <h3 class="font-semibold text-blue-600 mb-4">ข้อมูลส่วนตัว</h3>

        <form method="POST" action="{{ route('member.profile.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-blue-600 mb-1">ชื่อ-นามสกุล</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('name') border-danger @enderror">
                @error('name')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-blue-600 mb-1">อีเมล</label>
                <input type="email" value="{{ $user->email }}" disabled
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] text-text-muted">
                <p class="text-xs text-text-muted mt-1">ไม่สามารถเปลี่ยนอีเมลได้</p>
            </div>

            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-blue-600 mb-1">เบอร์โทร</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" required
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('phone') border-danger @enderror">
                @error('phone')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="id_card" class="block text-sm font-medium text-blue-600 mb-1">เลขบัตรประชาชน</label>
                <input type="text" value="{{ $user->id_card }}" disabled
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] text-text-muted">
            </div>

            <div class="mb-4">
                <label for="address" class="block text-sm font-medium text-blue-600 mb-1">ที่อยู่</label>
                <textarea name="address" id="address" rows="2" required
                          class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('address') border-danger @enderror">{{ old('address', $user->address) }}</textarea>
                @error('address')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:opacity-90 transition">
                บันทึกข้อมูล
            </button>
        </form>
    </div>

    <div class="bg-white rounded-[20px] p-6">
        <h3 class="font-semibold text-blue-600 mb-4">เปลี่ยนรหัสผ่าน</h3>

        <form method="POST" action="{{ route('member.profile.password') }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="current_password" class="block text-sm font-medium text-blue-600 mb-1">รหัสผ่านเดิม</label>
                <input type="password" name="current_password" id="current_password" required
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('current_password') border-danger @enderror">
                @error('current_password')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-blue-600 mb-1">รหัสผ่านใหม่</label>
                <input type="password" name="password" id="password" required
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('password') border-danger @enderror">
                @error('password')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block text-sm font-medium text-blue-600 mb-1">ยืนยันรหัสผ่านใหม่</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40">
            </div>

            <button type="submit" class="bg-white text-blue-600 border border-border py-2 px-4 rounded-[12px] hover:opacity-90 transition">
                เปลี่ยนรหัสผ่าน
            </button>
        </form>
    </div>
</div>
@endsection
