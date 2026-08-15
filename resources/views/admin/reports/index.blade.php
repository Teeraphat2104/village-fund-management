@extends('layouts.app')

@section('title', 'รายงาน')
@section('header', 'รายงานภาพรวม')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <a href="{{ route('admin.reports.savings') }}" class="bg-white rounded-[20px] p-6 hover:scale-[1.02] transition">
        <div class="flex items-center">
            <div class="p-3 rounded-[12px] bg-blue-100 text-blue-500">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="font-semibold text-blue-600 font-display">รายงานเงินสัจจะ</h3>
                <p class="text-sm text-text-muted">ยอดเงินสัจจะสะสมรายเดือน</p>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.reports.loans') }}" class="bg-white rounded-[20px] p-6 hover:scale-[1.02] transition">
        <div class="flex items-center">
            <div class="p-3 rounded-[12px] bg-ochre/20 text-ochre">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="font-semibold text-blue-600 font-display">รายงานเงินกู้</h3>
                <p class="text-sm text-text-muted">สถิติการขอกู้และอนุมัติ</p>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.reports.payments') }}" class="bg-white rounded-[20px] p-6 hover:scale-[1.02] transition">
        <div class="flex items-center">
            <div class="p-3 rounded-[12px] bg-ochre/20 text-ochre">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="font-semibold text-blue-600 font-display">รายงานการชำระหนี้</h3>
                <p class="text-sm text-text-muted">อัตราการชำระและค้างชำระ</p>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.reports.finance') }}" class="bg-white rounded-[20px] p-6 hover:scale-[1.02] transition">
        <div class="flex items-center">
            <div class="p-3 rounded-[12px] bg-terracotta/20 text-terracotta">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="font-semibold text-blue-600 font-display">รายงานบัญชี</h3>
                <p class="text-sm text-text-muted">รายรับ-รายจ่ายกองทุน</p>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.reports.members') }}" class="bg-white rounded-[20px] p-6 hover:scale-[1.02] transition">
        <div class="flex items-center">
            <div class="p-3 rounded-[12px] bg-danger/20 text-danger">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="font-semibold text-blue-600 font-display">รายงานสมาชิก</h3>
                <p class="text-sm text-text-muted">สถิติสมาชิกและเงินสัจจะ</p>
            </div>
        </div>
    </a>
</div>
@endsection