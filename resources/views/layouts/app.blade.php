<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ระบบกองทุนหมู่บ้าน')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-50 flex-shrink-0 flex flex-col">
            <div class="p-5 border-b border-border">
                <h1 class="font-display text-xl font-semibold text-blue-600">กองทุนหมู่บ้าน</h1>
                <p class="text-sm text-text-muted mt-1">{{ auth()->user()->name }}</p>
            </div>

            <nav class="p-3 flex-1 space-y-1">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        แดชบอร์ด
                    </a>
                    <a href="{{ route('admin.members.index') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('admin.members.*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        จัดการสมาชิก
                    </a>
                    <a href="{{ route('admin.loans.index') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('admin.loans.*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        ตรวจสอบเงินกู้
                    </a>
                    <a href="{{ route('admin.payments.index') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('admin.payments.*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        ตรวจสอบสลิป
                    </a>
                    <a href="{{ route('admin.savings.index') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('admin.savings.*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        เงินสัจจะ
                    </a>
                    <a href="{{ route('admin.finance.index') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('admin.finance.*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        บัญชีกองทุน
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('admin.reports.*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        รายงาน
                    </a>
                    <a href="{{ route('admin.announcements.index') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('admin.announcements.*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        ประกาศ
                    </a>
                @else
                    <a href="{{ route('member.dashboard') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('member.dashboard') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        แดชบอร์ด
                    </a>
                    <a href="{{ route('member.profile') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('member.profile*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        ข้อมูลส่วนตัว
                    </a>
                    <a href="{{ route('member.savings.index') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('member.savings.*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        เงินสัจจะ
                    </a>
                    <a href="{{ route('member.loans.index') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('member.loans.*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        ขอกู้เงิน
                    </a>
                    <a href="{{ route('member.payments.index') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('member.payments.*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        ชำระหนี้
                    </a>
                    <a href="{{ route('member.notifications.index') }}" class="block px-4 py-2.5 rounded-[12px] text-sm font-medium transition-all duration-300 {{ request()->routeIs('member.notifications.*') ? 'bg-blue-500 text-white' : 'text-text hover:bg-white hover:text-blue-600' }}">
                        แจ้งเตือน
                    </a>
                @endif
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white border-b border-border">
                <div class="flex items-center justify-between px-6 py-4">
                    <div>
                        <h2 class="font-display text-lg font-semibold text-blue-600">@yield('header')</h2>
                    </div>
                    <div class="flex items-center gap-4">
                        @if(auth()->user()->isMember())
                            <a href="{{ route('member.notifications.index') }}" class="relative text-text-muted hover:text-blue-600 transition-colors duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                                @if(auth()->user()->notifications()->whereNull('read_at')->count() > 0)
                                    <span class="absolute -top-1 -right-1 bg-terracotta text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">
                                        {{ auth()->user()->notifications()->whereNull('read_at')->count() }}
                                    </span>
                                @endif
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-text-muted hover:text-terracotta transition-colors duration-300">
                                ออกจากระบบ
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6 bg-slate-50">
                @if(session('success'))
                    <div class="bg-blue-50 border border-blue-200 text-blue-600 px-4 py-3 rounded-[12px] mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-danger/10 border border-danger/30 text-danger px-4 py-3 rounded-[12px] mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
