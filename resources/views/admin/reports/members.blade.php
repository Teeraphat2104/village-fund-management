@extends('layouts.app')

@section('title', 'รายงานสมาชิก')
@section('header', 'รายงานสมาชิก')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-[20px] p-6">
        <p class="text-sm text-text-muted">สมาชิกทั้งหมด</p>
        <p class="text-2xl font-semibold text-blue-600 font-display">{{ $totalMembers }}</p>
    </div>
    <div class="bg-white rounded-[20px] p-6">
        <p class="text-sm text-text-muted">Active</p>
        <p class="text-2xl font-semibold text-blue-500 font-display">{{ $activeMembers }}</p>
    </div>
    <div class="bg-white rounded-[20px] p-6">
        <p class="text-sm text-text-muted">รอตรวจสอบ</p>
        <p class="text-2xl font-semibold text-ochre font-display">{{ $pendingMembers }}</p>
    </div>
    <div class="bg-white rounded-[20px] p-6">
        <p class="text-sm text-text-muted">ระงับ</p>
        <p class="text-2xl font-semibold text-danger font-display">{{ $suspendedMembers }}</p>
    </div>
</div>

<div class="bg-white rounded-[20px] overflow-hidden">
    <div class="p-4 border-b border-border">
        <h3 class="font-semibold text-blue-600 font-display">สมาชิกและเงินสัจจะสะสม</h3>
    </div>
    <table class="min-w-full">
        <thead class="bg-slate-50 border-b border-border">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ชื่อ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">อีเมล</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">เงินสัจจะสะสม</th>
            </tr>
        </thead>
        <tbody class="bg-white">
            @forelse($membersWithSavings as $member)
                <tr class="border-b border-border">
                    <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $member->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $member->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ number_format($member->savings_sum_amount ?? 0, 2) }} บาท</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-4 text-center text-text-muted">ยังไม่มีข้อมูล</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection