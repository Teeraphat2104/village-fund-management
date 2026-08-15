@extends('layouts.app')

@section('title', 'รายงานเงินกู้')
@section('header', 'รายงานเงินกู้')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-[20px] p-6">
        <h3 class="font-semibold text-blue-600 font-display mb-4">เงินกู้คงเหลือ</h3>
        <p class="text-3xl font-semibold text-ochre">{{ number_format($totalLoans, 2) }} บาท</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Loans by Type -->
    <div class="bg-white rounded-[20px] overflow-hidden">
        <div class="p-4 border-b border-border">
            <h3 class="font-semibold text-blue-600 font-display">เงินกู้ตามประเภท</h3>
        </div>
        <table class="min-w-full">
            <thead class="bg-slate-50 border-b border-border">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ประเภท</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">จำนวนรายการ</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ยอดรวม</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @forelse($loansByType as $item)
                    <tr class="border-b border-border">
                        <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $item->loanType->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $item->count }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ number_format($item->total_amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-text-muted">ยังไม่มีข้อมูล</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Loans by Status -->
    <div class="bg-white rounded-[20px] overflow-hidden">
        <div class="p-4 border-b border-border">
            <h3 class="font-semibold text-blue-600 font-display">เงินกู้ตามสถานะ</h3>
        </div>
        <table class="min-w-full">
            <thead class="bg-slate-50 border-b border-border">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">สถานะ</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">จำนวนรายการ</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @foreach($loansByStatus as $item)
                    <tr class="border-b border-border">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-[12px]
                                {{ $item->status === 'pending' ? 'bg-ochre/20 text-ochre' : '' }}
                                {{ $item->status === 'approved' ? 'bg-blue-100 text-blue-500' : '' }}
                                {{ $item->status === 'rejected' ? 'bg-danger/20 text-danger' : '' }}
                                {{ $item->status === 'disbursed' ? 'bg-terracotta/20 text-terracotta' : '' }}
                            ">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $item->count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection