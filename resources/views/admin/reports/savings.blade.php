@extends('layouts.app')

@section('title', 'รายงานเงินสัจจะ')
@section('header', 'รายงานเงินสัจจะสะสม')

@section('content')
<div class="bg-white rounded-[20px] p-6 mb-6">
    <h3 class="font-semibold text-blue-600 font-display mb-4">ยอดเงินสัจจะสะสมทั้งหมด: {{ number_format($totalSavings, 2) }} บาท</h3>
</div>

<div class="bg-white rounded-[20px] overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-slate-50 border-b border-border">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">เดือน</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">จำนวนเงินรวม</th>
            </tr>
        </thead>
        <tbody class="bg-white">
            @forelse($savingsByMonth as $item)
                <tr class="border-b border-border">
                    <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $item->month }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ number_format($item->total, 2) }} บาท</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="px-6 py-4 text-center text-text-muted">ยังไม่มีข้อมูล</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection