@extends('layouts.app')

@section('title', 'รายละเอียดคำขอกู้')
@section('header', 'รายละเอียดคำขอกู้')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-[20px] p-6 mb-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-lg font-semibold text-blue-600">{{ $loan->user->name }}</h3>
                <p class="text-text-muted">{{ $loan->loanType->name }}</p>
            </div>
            <span class="px-3 py-1 text-sm rounded-full
                {{ $loan->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                {{ $loan->status === 'under_review' ? 'bg-green-100 text-blue-500' : '' }}
                {{ $loan->status === 'approved' ? 'bg-green-100 text-blue-500' : '' }}
                {{ $loan->status === 'rejected' ? 'bg-danger/15 text-danger' : '' }}
                {{ $loan->status === 'disbursed' ? 'bg-blue-100 text-blue-600' : '' }}
            ">
                {{ $loan->status_label }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-sm text-text-muted">จำนวนเงินที่ขอกู้</p>
                <p class="text-xl font-semibold text-blue-600">{{ number_format($loan->amount, 2) }} บาท</p>
            </div>
            <div>
                <p class="text-sm text-text-muted">จำนวนงวด</p>
                <p class="text-xl font-semibold text-blue-600">{{ $loan->terms }} งวด</p>
            </div>
        </div>

        <div class="mb-4">
            <p class="text-sm text-text-muted">วัตถุประสงค์</p>
            <p class="text-blue-600">{{ $loan->purpose }}</p>
        </div>

        @if($loan->rejection_reason)
            <div class="bg-danger/10 border border-danger/30 rounded-[12px] p-4 mb-4">
                <p class="text-sm text-danger font-medium">เหตุผลที่ไม่อนุมัติ</p>
                <p class="text-danger">{{ $loan->rejection_reason }}</p>
            </div>
        @endif

        <!-- Action Buttons -->
        @if(in_array($loan->status, ['pending', 'under_review']))
            <div class="flex flex-wrap gap-4">
                @if($loan->status === 'pending')
                    <form method="POST" action="{{ route('admin.loans.review', $loan) }}">
                        @csrf
                        <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:opacity-90">
                            เริ่มพิจารณา
                        </button>
                    </form>
                @endif

                <button type="button" onclick="document.getElementById('approveModal').classList.remove('hidden')" class="bg-blue-500 text-white py-2 px-4 rounded-[12px] hover:opacity-90">
                    อนุมัติ
                </button>

                <button type="button" onclick="document.getElementById('rejectModal').classList.remove('hidden')" class="bg-danger text-white py-2 px-4 rounded-[12px] hover:opacity-90">
                    ปฏิเสธ
                </button>
            </div>
        @endif

        @if($loan->status === 'approved')
            <form method="POST" action="{{ route('admin.loans.disburse', $loan) }}">
                @csrf
                <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:opacity-90">
                    เบิกเงิน
                </button>
            </form>
        @endif
    </div>

    @if($loan->payments->isNotEmpty())
        <div class="bg-white rounded-[20px] overflow-hidden">
            <div class="p-4 border-b border-border">
                <h3 class="font-semibold text-blue-600">กำหนดการชำระหนี้</h3>
            </div>
            <table class="min-w-full">
                <thead class="bg-slate-50 border-b border-border">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">งวดที่</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">วันครบกำหนด</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">เงินต้น</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ดอกเบี้ย</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ยอดชำระ</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">สถานะ</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-border">
                    @foreach($loan->payments as $index => $payment)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $payment->due_date->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ number_format($payment->principal, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ number_format($payment->interest, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ number_format($payment->amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full
                                    {{ $payment->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                                    {{ $payment->status === 'paid' ? 'bg-green-100 text-blue-500' : '' }}
                                    {{ $payment->status === 'overdue' ? 'bg-danger/15 text-danger' : '' }}
                                ">
                                    {{ $payment->status_label }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Approve Modal -->
<div id="approveModal" class="hidden fixed inset-0 bg-blue-100/50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-[20px] bg-white">
        <h3 class="text-lg font-semibold text-blue-600 mb-4">อนุมัติคำขอกู้</h3>
        <form method="POST" action="{{ route('admin.loans.approve', $loan) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-blue-600 mb-1">วงเงินที่อนุมัติ</label>
                <input type="number" name="approved_amount" value="{{ $loan->amount }}" required min="1" step="0.01"
                       class="w-full bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 focus:outline-none">
            </div>
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 text-white py-2 px-4 rounded-[12px] hover:opacity-90">อนุมัติ</button>
                <button type="button" onclick="document.getElementById('approveModal').classList.add('hidden')" class="bg-white text-text-muted border border-border py-2 px-4 rounded-[12px] hover:bg-slate-50">ยกเลิก</button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-blue-100/50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-[20px] bg-white">
        <h3 class="text-lg font-semibold text-blue-600 mb-4">ปฏิเสธคำขอกู้</h3>
        <form method="POST" action="{{ route('admin.loans.reject', $loan) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-blue-600 mb-1">เหตุผลที่ปฏิเสธ</label>
                <textarea name="rejection_reason" rows="3" required
                          class="w-full bg-slate-50 border border-border rounded-[12px] px-3 py-2 focus:ring-2 focus:ring-blue-400/40 focus:outline-none"></textarea>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="bg-danger text-white py-2 px-4 rounded-[12px] hover:opacity-90">ปฏิเสธ</button>
                <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="bg-white text-text-muted border border-border py-2 px-4 rounded-[12px] hover:bg-slate-50">ยกเลิก</button>
            </div>
        </form>
    </div>
</div>
@endsection
