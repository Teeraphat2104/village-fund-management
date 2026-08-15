@extends('layouts.app')

@section('title', 'รายละเอียดประกาศ')
@section('header', 'รายละเอียดประกาศ')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-[20px] p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-lg font-semibold text-blue-600 font-display">{{ $announcement->title }}</h3>
                <p class="text-sm text-text-muted font-display">ประกาศโดย: {{ $announcement->poster->name }}</p>
                <p class="text-sm text-text-muted font-display">วันที่: {{ $announcement->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <span class="px-3 py-1 text-sm rounded-full font-display {{ $announcement->is_active ? 'bg-blue-100 text-blue-500' : 'bg-border text-text-muted' }}">
                {{ $announcement->is_active ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}
            </span>
        </div>

        <div class="prose max-w-none mb-6 font-display text-blue-600">
            {!! nl2br(e($announcement->content)) !!}
        </div>

        <div class="flex gap-4">
            <a href="{{ route('admin.announcements.edit', $announcement) }}" class="bg-blue-600 text-white py-2 px-4 rounded-[12px] hover:opacity-90 font-display">
                แก้ไข
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="bg-white text-blue-600 border border-border py-2 px-4 rounded-[12px] hover:opacity-90 font-display">
                กลับ
            </a>
        </div>
    </div>
</div>
@endsection
