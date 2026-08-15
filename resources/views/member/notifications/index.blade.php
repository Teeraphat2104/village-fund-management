@extends('layouts.app')

@section('title', 'แจ้งเตือน')
@section('header', 'แจ้งเตือน')

@section('content')
<div class="mb-4">
    @if(auth()->user()->notifications()->whereNull('read_at')->count() > 0)
        <form method="POST" action="{{ route('member.notifications.readAll') }}" class="inline">
            @csrf
            <button type="submit" class="bg-white text-blue-600 border border-border py-2 px-4 rounded-[12px] hover:bg-slate-50 transition">
                อ่านทั้งหมด
            </button>
        </form>
    @endif
</div>

<div class="bg-white rounded-[20px] overflow-hidden">
    <div class="divide-y border-border">
        @forelse($notifications as $notification)
            <div class="p-4 {{ $notification->isRead() ? 'bg-white' : 'bg-slate-50/40' }}">
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="font-display font-medium {{ $notification->isRead() ? 'text-text-muted' : 'text-blue-600' }}">
                            {{ $notification->title }}
                        </h4>
                        <p class="text-sm text-blue-600 mt-1">{{ $notification->message }}</p>
                        <p class="text-xs text-text-muted mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    @if(!$notification->isRead())
                        <form method="POST" action="{{ route('member.notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="text-blue-600 hover:underline text-sm">
                                ทำเครื่องหมายอ่านแล้ว
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-4 text-center text-text-muted">
                ยังไม่มีแจ้งเตือน
            </div>
        @endforelse
    </div>
    <div class="px-6 py-4">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
