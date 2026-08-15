@extends('layouts.app')

@section('title', 'รายละเอียดสมาชิก')
@section('header', 'รายละเอียดสมาชิก')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-[20px] p-6 mb-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-lg font-semibold text-blue-600">{{ $member->name }}</h3>
                <p class="text-text-muted">{{ $member->email }}</p>
            </div>
            <span class="px-3 py-1 text-sm rounded-full
                {{ $member->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                {{ $member->status === 'active' ? 'bg-green-100 text-blue-500' : '' }}
                {{ $member->status === 'suspended' ? 'bg-danger/15 text-danger' : '' }}
            ">
                {{ $member->status === 'pending' ? 'รอตรวจสอบ' : ($member->status === 'active' ? 'Active' : 'ระงับ') }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-sm text-text-muted">เบอร์โทร</p>
                <p class="font-medium text-blue-600">{{ $member->phone }}</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">เลขบัตรประชาชน</p>
                <p class="font-medium text-blue-600">{{ $member->id_card }}</p>
            </div>
            <div class="col-span-2">
                <p class="text-sm text-text-muted">ที่อยู่</p>
                <p class="font-medium text-blue-600">{{ $member->address }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div class="p-4 bg-sage/10 rounded-[12px]">
                <p class="text-sm text-text-muted">เงินสัจจะสะสม</p>
                <p class="text-xl font-semibold text-blue-500">{{ number_format($totalSavings, 2) }} บาท</p>
            </div>
            <div class="p-4 bg-danger/10 rounded-[12px]">
                <p class="text-sm text-text-muted">หนี้คงเหลือ</p>
                <p class="text-xl font-semibold text-danger">{{ number_format($outstandingDebt, 2) }} บาท</p>
            </div>
        </div>

        @if($member->status === 'pending')
            <div class="flex gap-4">
                <form method="POST" action="{{ route('admin.members.approve', $member) }}">
                    @csrf
                    <button type="submit" class="bg-blue-500 text-white py-2 px-4 rounded-[12px] hover:bg-sage/90">
                        อนุมัติสมาชิก
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.members.suspend', $member) }}">
                    @csrf
                    <button type="submit" class="bg-danger text-white py-2 px-4 rounded-[12px] hover:bg-danger/90">
                        ปฏิเสธ
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Savings History -->
    <div class="bg-white rounded-[20px] p-6 mb-6">
        <h3 class="font-semibold text-blue-600 mb-4">ประวัติเงินสัจจะ</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-muted uppercase">เดือน</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-muted uppercase">จำนวนเงิน</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-muted uppercase">สถานะ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($member->savings as $saving)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap text-blue-600">{{ $saving->month }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-blue-600">{{ number_format($saving->amount, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full
                                    {{ $saving->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                                    {{ $saving->status === 'approved' ? 'bg-green-100 text-blue-500' : '' }}
                                    {{ $saving->status === 'rejected' ? 'bg-danger/15 text-danger' : '' }}
                                ">
                                    {{ $saving->status === 'pending' ? 'รอตรวจสอบ' : ($saving->status === 'approved' ? 'อนุมัติ' : 'ปฏิเสธ') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-center text-text-muted">ยังไม่มีข้อมูล</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Loans History -->
    <div class="bg-white rounded-[20px] p-6">
        <h3 class="font-semibold text-blue-600 mb-4">ประวัติเงินกู้</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-muted uppercase">ประเภท</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-muted uppercase">จำนวนเงิน</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-text-muted uppercase">สถานะ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($member->loans as $loan)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap text-blue-600">{{ $loan->loanType->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-blue-600">{{ number_format($loan->amount, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full
                                    {{ $loan->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                                    {{ $loan->status === 'approved' ? 'bg-green-100 text-blue-500' : '' }}
                                    {{ $loan->status === 'rejected' ? 'bg-danger/15 text-danger' : '' }}
                                    {{ $loan->status === 'disbursed' ? 'bg-blue-100 text-blue-600' : '' }}
                                ">
                                    {{ $loan->status_label }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-center text-text-muted">ยังไม่มีข้อมูล</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
