@extends('layouts.guest')

@section('title', 'สมัครสมาชิก')

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-text mb-1.5">ชื่อ-นามสกุล</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required
               class="w-full px-4 py-2.5 bg-slate-50 border border-border rounded-[12px] text-sm text-text placeholder-text-light focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:border-blue-400 transition-all duration-300 @error('name') border-danger @enderror">
        @error('name')
            <p class="text-danger text-sm mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-text mb-1.5">อีเมล</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required
               class="w-full px-4 py-2.5 bg-slate-50 border border-border rounded-[12px] text-sm text-text placeholder-text-light focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:border-blue-400 transition-all duration-300 @error('email') border-danger @enderror">
        @error('email')
            <p class="text-danger text-sm mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="phone" class="block text-sm font-medium text-text mb-1.5">เบอร์โทร</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
               class="w-full px-4 py-2.5 bg-slate-50 border border-border rounded-[12px] text-sm text-text placeholder-text-light focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:border-blue-400 transition-all duration-300 @error('phone') border-danger @enderror">
        @error('phone')
            <p class="text-danger text-sm mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="id_card" class="block text-sm font-medium text-text mb-1.5">เลขบัตรประชาชน</label>
        <input type="text" name="id_card" id="id_card" value="{{ old('id_card') }}" required maxlength="13"
               class="w-full px-4 py-2.5 bg-slate-50 border border-border rounded-[12px] text-sm text-text placeholder-text-light focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:border-blue-400 transition-all duration-300 @error('id_card') border-danger @enderror">
        @error('id_card')
            <p class="text-danger text-sm mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="address" class="block text-sm font-medium text-text mb-1.5">ที่อยู่</label>
        <textarea name="address" id="address" rows="2" required
                  class="w-full px-4 py-2.5 bg-slate-50 border border-border rounded-[12px] text-sm text-text placeholder-text-light focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:border-blue-400 transition-all duration-300 @error('address') border-danger @enderror">{{ old('address') }}</textarea>
        @error('address')
            <p class="text-danger text-sm mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-text mb-1.5">รหัสผ่าน</label>
        <input type="password" name="password" id="password" required
               class="w-full px-4 py-2.5 bg-slate-50 border border-border rounded-[12px] text-sm text-text placeholder-text-light focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:border-blue-400 transition-all duration-300 @error('password') border-danger @enderror">
        @error('password')
            <p class="text-danger text-sm mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-6">
        <label for="password_confirmation" class="block text-sm font-medium text-text mb-1.5">ยืนยันรหัสผ่าน</label>
        <input type="password" name="password_confirmation" id="password_confirmation" required
               class="w-full px-4 py-2.5 bg-slate-50 border border-border rounded-[12px] text-sm text-text placeholder-text-light focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:border-blue-400 transition-all duration-300">
    </div>

    <button type="submit" class="w-full bg-blue-600 text-white py-2.5 px-4 rounded-[12px] font-medium hover:bg-blue-500 transition-colors duration-300">
        สมัครสมาชิก
    </button>

    <p class="text-center mt-5 text-sm text-text-muted">
        มีบัญชีอยู่แล้ว?
        <a href="{{ route('login') }}" class="text-blue-500 hover:text-blue-600 font-medium transition-colors duration-300">เข้าสู่ระบบ</a>
    </p>
</form>
@endsection
