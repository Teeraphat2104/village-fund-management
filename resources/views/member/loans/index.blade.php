@extends('layouts.app')

@section('title', 'ขอกู้เงิน')
@section('header', 'รายการขอกู้เงิน')

@section('content')
<div class="mb-4">
    <a href="{{ route('member.loans.create') }}" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:opacity-90 transition">
        ขอกู้เงินใหม่
    </a>
</div>

<div class="bg-white rounded-[20px] overflow-hidden">
    <table class="min-w-full divide-y divide-border">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">ประเภทเงินกู้</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">จำนวนเงิน</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">จำนวนงวด</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">สถานะ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">วันที่ทำรายการ</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-border">
            @forelse($loans as $loan)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('member.loans.show', $loan) }}" class="text-blue-600 hover:underline">
                            {{ $loan->loanType->name }}
                        </a>
                    </td>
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
                        {{ $loan->created_at->format('d/m/Y H:i') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-text-muted">ยังไม่มีรายการขอกู้เงิน</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">
        {{ $loans->links() }}
    </div>
</div>
@endsection
