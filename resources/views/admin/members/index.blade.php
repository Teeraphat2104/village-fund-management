@extends('layouts.app')

@section('title', 'จัดการสมาชิก')
@section('header', 'จัดการสมาชิก')

@section('content')
<div class="mb-4 flex flex-wrap items-center gap-4">
    <a href="{{ route('admin.members.create') }}" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:bg-blue-600/90 transition">
        + เพิ่มสมาชิก
    </a>
    <form method="GET" action="{{ route('admin.members.index') }}" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="ค้นหาชื่อ, อีเมล, เลขบัตร..."
               class="px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40">
        <select name="status" class="px-3 py-2 bg-slate-50 border border-border rounded-[12px] focus:outline-none focus:ring-2 focus:ring-blue-400/40">
            <option value="">ทุกสถานะ</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>รอตรวจสอบ</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>ระงับ</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-[12px] hover:bg-blue-600/90">ค้นหา</button>
    </form>
</div>

<div class="bg-white rounded-[20px] overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">ชื่อ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">อีเมล</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">เบอร์โทร</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">สถานะ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted uppercase">การดำเนินการ</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border">
            @forelse($members as $member)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('admin.members.show', $member) }}" class="text-terracotta hover:underline">
                            {{ $member->name }}
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $member->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-blue-600">{{ $member->phone }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $member->status === 'pending' ? 'bg-ochre/15 text-ochre' : '' }}
                            {{ $member->status === 'active' ? 'bg-green-100 text-blue-500' : '' }}
                            {{ $member->status === 'suspended' ? 'bg-danger/15 text-danger' : '' }}
                        ">
                            {{ $member->status === 'pending' ? 'รอตรวจสอบ' : ($member->status === 'active' ? 'Active' : 'ระงับ') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if($member->status === 'pending')
                            <form method="POST" action="{{ route('admin.members.approve', $member) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-blue-500 hover:underline">อนุมัติ</button>
                            </form>
                        @elseif($member->status === 'active')
                            <form method="POST" action="{{ route('admin.members.suspend', $member) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-danger hover:underline">ระงับ</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.members.activate', $member) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-terracotta hover:underline">เปิดใช้งาน</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-text-muted">ไม่พบสมาชิก</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">
        {{ $members->withQueryString()->links() }}
    </div>
</div>
@endsection
