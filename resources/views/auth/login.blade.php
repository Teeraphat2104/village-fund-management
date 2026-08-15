@extends('layouts.guest')

@section('title', 'เข้าสู่ระบบ')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-text mb-1.5">อีเมล</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
               class="w-full px-4 py-2.5 bg-slate-50 border border-border rounded-[12px] text-sm text-text placeholder-text-light focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:border-blue-400 transition-all duration-300 @error('email') border-danger @enderror">
        @error('email')
            <p class="text-danger text-sm mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-6">
        <label for="password" class="block text-sm font-medium text-text mb-1.5">รหัสผ่าน</label>
        <input type="password" name="password" id="password" required
               class="w-full px-4 py-2.5 bg-slate-50 border border-border rounded-[12px] text-sm text-text placeholder-text-light focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:border-blue-400 transition-all duration-300 @error('password') border-danger @enderror">
        @error('password')
            <p class="text-danger text-sm mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="w-full bg-blue-600 text-white py-2.5 px-4 rounded-[12px] font-medium hover:bg-blue-500 transition-colors duration-300">
        เข้าสู่ระบบ
    </button>

    <p class="text-center mt-5 text-sm text-text-muted">
        ยังไม่มีบัญชี?
        <a href="{{ route('register') }}" class="text-blue-500 hover:text-blue-600 font-medium transition-colors duration-300">สมัครสมาชิก</a>
    </p>
</form>
@endsection
