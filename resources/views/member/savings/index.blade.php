@extends('layouts.app')

@section('title', 'เงินสัจจะ')
@section('header', 'เงินสัจจะสะสม')

@section('content')
<div class="mb-4">
    <a href="{{ route('member.savings.create') }}" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:bg-blue-600/90 transition">
        ส่งสลิปเงินสัจจะ
    </a>
</div>

<div class="bg-white rounded-[20px] overflow-hidden">
    <table class="min-w-full divide-y border-border">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">เดือน</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">จำนวนเงิน</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">สถานะ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase tracking-wider">วันที่ทำรายการ</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y border-border">
            @forelse($savings as $saving)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $saving->month }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ number_format($saving->amount, 2) }} บาท</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $saving->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                            {{ $saving->status === 'approved' ? 'bg-green-100 text-blue-500' : '' }}
                            {{ $saving->status === 'rejected' ? 'bg-danger/15 text-danger' : '' }}
                        ">
                            {{ $saving->status === 'pending' ? 'รอตรวจสอบ' : ($saving->status === 'approved' ? 'อนุมัติแล้ว' : 'ถูกปฏิเสธ') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-text-muted">
                        {{ $saving->created_at->format('d/m/Y H:i') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-text-muted">ยังไม่มีข้อมูลเงินสัจจะ</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">
        {{ $savings->links() }}
    </div>
</div>
@endsection
