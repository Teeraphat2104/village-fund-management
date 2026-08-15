@extends('layouts.app')

@section('title', 'เพิ่มสมาชิก')
@section('header', 'เพิ่มสมาชิก')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.members.store') }}">
        @csrf

        <div class="bg-white rounded-[20px] p-6 mb-6">
            <h3 class="font-semibold text-blue-600 mb-4">ข้อมูลส่วนตัว</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-blue-600 mb-1">ชื่อ-นามสกุล *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('name') border-danger @enderror">
                    @error('name')
                        <p class="text-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-blue-600 mb-1">อีเมล *</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                           class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('email') border-danger @enderror">
                    @error('email')
                        <p class="text-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-blue-600 mb-1">เบอร์โทร *</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                           class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('phone') border-danger @enderror">
                    @error('phone')
                        <p class="text-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="id_card" class="block text-sm font-medium text-blue-600 mb-1">เลขบัตรประชาชน *</label>
                    <input type="text" name="id_card" id="id_card" value="{{ old('id_card') }}" required maxlength="13"
                           class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('id_card') border-danger @enderror">
                    @error('id_card')
                        <p class="text-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <label for="address" class="block text-sm font-medium text-blue-600 mb-1">ที่อยู่ *</label>
                <textarea name="address" id="address" rows="3" required
                          class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('address') border-danger @enderror">{{ old('address') }}</textarea>
                @error('address')
                    <p class="text-danger text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="bg-white rounded-[20px] p-6 mb-6">
            <h3 class="font-semibold text-blue-600 mb-4">รหัสผ่าน</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-blue-600 mb-1">รหัสผ่าน *</label>
                    <input type="password" name="password" id="password" required
                           class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40 @error('password') border-danger @enderror">
                    @error('password')
                        <p class="text-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-blue-600 mb-1">ยืนยันรหัสผ่าน *</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                           class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[20px] p-6 mb-6">
            <h3 class="font-semibold text-blue-600 mb-4">บทบาทและสถานะ</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="role" class="block text-sm font-medium text-blue-600 mb-1">บทบาท *</label>
                    <select name="role" id="role" required
                            class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40">
                        <option value="member" {{ old('role') === 'member' ? 'selected' : '' }}>สมาชิก</option>
                    </select>
                    <input type="hidden" name="role" value="member">
                    @error('role')
                        <p class="text-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-blue-600 mb-1">สถานะ *</label>
                    <select name="status" id="status" required
                            class="w-full px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40">
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>รอตรวจสอบ</option>
                    </select>
                    @error('status')
                        <p class="text-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded-[12px] hover:bg-blue-600/90 transition">
                เพิ่มสมาชิก
            </button>
            <a href="{{ route('admin.members.index') }}" class="bg-white text-text-muted border border-border py-2 px-6 rounded-[12px] hover:bg-slate-50 transition">
                ยกเลิก
            </a>
        </div>
    </form>
</div>
@endsection
