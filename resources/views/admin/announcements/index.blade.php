@extends('layouts.app')

@section('title', 'จัดการประกาศ')
@section('header', 'จัดการประกาศ')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.announcements.create') }}" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:opacity-90 transition font-display">
        สร้างประกาศใหม่
    </a>
</div>

<div class="bg-white rounded-[20px] overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted border-b border-border font-display">หัวข้อ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted border-b border-border font-display">สถานะ</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted border-b border-border font-display">ประกาศโดย</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted border-b border-border font-display">วันที่</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-text-muted border-b border-border font-display">การดำเนินการ</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border">
            @forelse($announcements as $announcement)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('admin.announcements.show', $announcement) }}" class="text-terracotta hover:underline font-display">
                            {{ $announcement->title }}
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full font-display {{ $announcement->is_active ? 'bg-blue-100 text-blue-500' : 'bg-border text-text-muted' }}">
                            {{ $announcement->is_active ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap font-display">{{ $announcement->poster->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-text-muted font-display">{{ $announcement->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <a href="{{ route('admin.announcements.edit', $announcement) }}" class="text-terracotta hover:underline font-display">แก้ไข</a>
                        <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" class="inline ml-2"
                              onsubmit="return confirm('คุณต้องการลบประกาศนี้ใช่หรือไม่?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-danger hover:underline font-display">ลบ</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-text-muted font-display">ยังไม่มีประกาศ</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">
        {{ $announcements->links() }}
    </div>
</div>
@endsection
