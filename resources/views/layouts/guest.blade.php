<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ระบบกองทุนหมู่บ้าน')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-50">
    <div class="w-full max-w-md px-4">
        <div class="bg-white rounded-[20px] p-8 shadow-sm">
            <div class="text-center mb-8">
                <h1 class="font-display text-2xl font-semibold text-blue-600">ระบบกองทุนหมู่บ้าน</h1>
                <p class="text-text-muted mt-2 text-sm">กองทุนเงินล้าน</p>
            </div>

            @if(session('success'))
                <div class="bg-blue-50 border border-blue-200 text-blue-600 px-4 py-3 rounded-[12px] mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
