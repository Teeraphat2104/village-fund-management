@extends('layouts.app')

@section('title', 'แดชบอร์ด - สมาชิก')
@section('header', 'แดชบอร์ด')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Savings -->
    <div class="bg-white rounded-[20px] p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-sage/20 text-blue-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-text-muted">เงินสัจจะสะสม</p>
                <p class="text-2xl font-semibold text-blue-600">{{ number_format($totalSavings, 2) }}</p>
            </div>
        </div>
    </div>

    <!-- Outstanding Debt -->
    <div class="bg-white rounded-[20px] p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-danger/20 text-danger">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-text-muted">หนี้คงเหลือ</p>
                <p class="text-2xl font-semibold text-blue-600">{{ number_format($outstandingDebt, 2) }}</p>
            </div>
        </div>
    </div>

    <!-- Pending Loans -->
    <div class="bg-white rounded-[20px] p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-ochre/20 text-ochre">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-text-muted">คำขอกู้รอตรวจสอบ</p>
                <p class="text-2xl font-semibold text-blue-600">{{ auth()->user()->loans()->where('status', 'pending')->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Notifications -->
    <div class="bg-white rounded-[20px] p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-text-muted">แจ้งเตือนใหม่</p>
                <p class="text-2xl font-semibold text-blue-600">{{ $unreadNotifications }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Loans -->
    <div class="bg-white rounded-[20px] overflow-hidden">
        <div class="p-4 border-b border-border">
            <h3 class="font-semibold text-blue-600">คำขอกู้ล่าสุด</h3>
        </div>
        <div class="p-4">
            @if($recentLoans->isEmpty())
                <p class="text-text-muted text-center py-4">ยังไม่มีคำขอกู้</p>
            @else
                <div class="space-y-3">
                    @foreach($recentLoans as $loan)
                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-[12px]">
                            <div>
                                <p class="font-medium text-blue-600">{{ $loan->loanType->name }}</p>
                                <p class="text-sm text-text-muted">{{ number_format($loan->amount, 2) }} บาท</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $loan->status === 'pending' ? 'bg-ochre/20 text-ochre' : '' }}
                                {{ $loan->status === 'approved' ? 'bg-sage/20 text-blue-500' : '' }}
                                {{ $loan->status === 'rejected' ? 'bg-danger/20 text-danger' : '' }}
                                {{ $loan->status === 'disbursed' ? 'bg-blue-100 text-blue-600' : '' }}
                            ">
                                {{ $loan->status_label }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Notifications -->
    <div class="bg-white rounded-[20px] overflow-hidden">
        <div class="p-4 border-b border-border">
            <h3 class="font-semibold text-blue-600">แจ้งเตือนล่าสุด</h3>
        </div>
        <div class="p-4">
            @if($recentNotifications->isEmpty())
                <p class="text-text-muted text-center py-4">ยังไม่มีแจ้งเตือน</p>
            @else
                <div class="space-y-3">
                    @foreach($recentNotifications as $notification)
                        <div class="p-3 {{ $notification->isRead() ? 'bg-slate-50' : 'bg-slate-50/60' }} rounded-[12px]">
                            <p class="font-medium text-blue-600">{{ $notification->title }}</p>
                            <p class="text-sm text-text-muted">{{ Str::limit($notification->message, 100) }}</p>
                            <p class="text-xs text-text-muted/70 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
