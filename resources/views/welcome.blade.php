<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>กองทุนหมู่บ้าน</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50">

    <!-- Hero -->
    <section class="bg-blue-50 py-20 px-4">
        <div class="max-w-4xl mx-auto text-center relative z-10">
            <div class="mb-6">
                <span class="inline-block px-4 py-1.5 bg-sage/15 text-blue-500 rounded-full text-sm font-medium">กองทุนเงินล้าน</span>
            </div>
            <h1 class="font-display text-4xl md:text-5xl font-semibold text-blue-600 mb-4">
                กองทุนหมู่บ้าน
            </h1>
            <p class="text-text-muted text-lg mb-10 max-w-2xl mx-auto">
                ระบบจัดการกองทุนหมู่บ้านสำหรับชุมชนของคุณ<br>
                ออมเงิน กู้เงิน ตรวจสอบสลิป — โปร่งใส ตรวจสอบได้
            </p>
            <div class="flex items-center justify-center gap-4">
                <a href="{{ route('login') }}" class="px-8 py-3 bg-blue-600 text-white rounded-[12px] font-medium hover:bg-blue-500 transition-colors duration-300">
                    เข้าสู่ระบบ
                </a>
                <a href="{{ route('register') }}" class="px-8 py-3 bg-white text-blue-600 border border-border rounded-[12px] font-medium hover:bg-slate-50 transition-colors duration-300">
                    สมัครสมาชิก
                </a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-20 px-4">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-14">
                <h2 class="font-display text-2xl font-semibold text-blue-600 mb-3">ฟีเจอร์หลัก</h2>
                <p class="text-text-muted">จัดการกองทุนได้ครบจบในที่เดียว</p>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="bg-white rounded-[20px] p-6">
                    <div class="w-12 h-12 bg-sage/15 rounded-[12px] flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-display text-lg font-semibold text-blue-600 mb-2">เงินสัจจะ</h3>
                    <p class="text-text-muted text-sm leading-relaxed">ฝากเงินสะสมรายเดือน ตรวจสอบสถานะการอนุมัติ และดูประวัติการฝากทั้งหมด</p>
                </div>
                <!-- Feature 2 -->
                <div class="bg-white rounded-[20px] p-6">
                    <div class="w-12 h-12 bg-terracotta/15 rounded-[12px] flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="font-display text-lg font-semibold text-blue-600 mb-2">เงินกู้</h3>
                    <p class="text-text-muted text-sm leading-relaxed">ขอกู้เงินออนไลน์ เลือกประเภทเงินกู้ จำนวนเงิน และงวดผ่อนชำระ</p>
                </div>
                <!-- Feature 3 -->
                <div class="bg-white rounded-[20px] p-6">
                    <div class="w-12 h-12 bg-ochre/15 rounded-[12px] flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-ochre" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"></path>
                        </svg>
                    </div>
                    <h3 class="font-display text-lg font-semibold text-blue-600 mb-2">ตรวจสอบสลิป</h3>
                    <p class="text-text-muted text-sm leading-relaxed">อัปโหลดสลิปการโอนเงิน ฝ่ายบริหารตรวจสอบและอนุมัติทันที</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-blue-50 py-10 px-4">
        <div class="max-w-5xl mx-auto text-center relative z-10">
            <p class="font-display text-lg font-semibold text-blue-600 mb-2">กองทุนหมู่บ้าน</p>
            <p class="text-text-muted text-sm">กองทุนเงินล้าน &mdash; ระบบจัดการกองทุนสำหรับชุมชน</p>
        </div>
    </footer>

</body>
</html>
