@extends('layouts.app')

@section('title', 'ตรวจสอบเงินกู้')
@section('header', 'ตรวจสอบคำขอกู้เงิน')

@section('content')
<div class="mb-4">
    <form method="GET" action="{{ route('admin.loans.index') }}" class="flex gap-2">
        <select name="status" class="bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 focus:outline-none">
            <option value="">ทุกสถานะ</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>รอตรวจสอบ</option>
            <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>กำลังพิจารณา</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>อนุมัติแล้ว</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>ไม่อนุมัติ</option>
            <option value="disbursed" {{ request('status') === 'disbursed' ? 'selected' : '' }}>เบิกแล้ว</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-[12px] hover:opacity-90">ค้นหา</button>
    </form>
</div>

<div class="bg-white rounded-[20px] overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-slate-50 border-b border-border">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ผู้กู้</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ประเภท</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">จำนวนเงิน</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">งวด</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">สถานะ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">วันที่</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-border">
            @forelse($loans as $loan)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('admin.loans.show', $loan) }}" class="text-blue-600 hover:underline">
                            {{ $loan->user->name }}
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $loan->loanType->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ number_format($loan->amount, 2) }} บาท</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $loan->terms }} งวด</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $loan->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                            {{ $loan->status === 'under_review' ? 'bg-green-100 text-blue-500' : '' }}
                            {{ $loan->status === 'approved' ? 'bg-green-100 text-blue-500' : '' }}
                            {{ $loan->status === 'rejected' ? 'bg-danger/15 text-danger' : '' }}
                            {{ $loan->status === 'disbursed' ? 'bg-blue-100 text-blue-600' : '' }}
                        ">
                            {{ $loan->status_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-text-muted">
                        {{ $loan->created_at->format('d/m/Y') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-text-muted">ไม่พบรายการ</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">
        {{ $loans->withQueryString()->links() }}
    </div>
</div>
@endsection
