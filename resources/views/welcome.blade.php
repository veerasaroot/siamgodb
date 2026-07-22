@extends('layouts.site')

@section('title', 'SiamGoDB — คลังฐานข้อมูลเกมหมากล้อมของคนไทย')

@section('content')
    {{-- Hero (พื้นหลังสีเดียวกับ body) --}}
    <section class="relative overflow-hidden bg-sky text-ink">
        {{-- ภาพประกอบมุมบนขวา --}}
        <img src="/images/bg.png" alt="" aria-hidden="true"
             class="pointer-events-none select-none absolute top-0 right-0 z-0 w-[60%] max-w-3xl opacity-90">
        {{-- ภาพประกอบมุมล่างซ้าย (หมุน 180°) --}}
        <img src="/images/bg.png" alt="" aria-hidden="true"
             class="pointer-events-none select-none absolute bottom-0 left-0 z-[5] w-[42%] max-w-lg rotate-180 opacity-70">
        {{-- ไล่เฉดสีพื้นด้านซ้ายเพื่อให้ตัวอักษรอ่านง่าย และภาพกลืนไปกับพื้น --}}
        <div class="absolute inset-0 z-0 bg-gradient-to-r from-sky via-sky/85 to-transparent"></div>

        <div class="container-app relative z-10 py-16 sm:py-20 lg:py-24">
            <div class="max-w-xl">
                <span class="chip bg-navy-600/10 text-navy-700 ring-1 ring-navy-600/15">
                    <span class="h-2 w-2 rounded-full bg-gold"></span>
                    ฐานข้อมูลเกมหมากล้อมโดยชุมชนไทย
                </span>
                <h1 class="mt-5 text-4xl font-bold leading-tight text-navy-800 sm:text-5xl">
                    คลังเกม<span class="text-accent">หมากล้อม</span><br class="hidden sm:block">
                    ของคนไทย
                </h1>
                <p class="mt-5 max-w-lg text-lg text-slate-600">
                    ค้นหา ศึกษา และเก็บบันทึกเกมโกะ (Weiqi / Baduk) ของนักกีฬาไทย
                    เปิดให้ทุกคนสมัครสมาชิกเพื่อร่วมลงข้อมูลเกมของตัวเองได้ฟรี
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('games.index') }}" class="btn-accent text-base">เปิดคลังเกม</a>
                    @auth
                        <a href="{{ route('games.create') }}" class="btn-ghost text-base">ลงเกมใหม่</a>
                    @else
                        <a href="{{ route('register') }}" class="btn-ghost text-base">สมัครเพื่อลงเกม</a>
                    @endauth
                </div>
            </div>

            {{-- สถิติ --}}
            <div class="mt-14 grid grid-cols-3 gap-4 sm:max-w-lg">
                @foreach ([
                    ['label' => 'เกมในระบบ', 'value' => $stats['games']],
                    ['label' => 'นักหมากล้อม', 'value' => $stats['players']],
                    ['label' => 'สมาชิก', 'value' => $stats['members']],
                ] as $s)
                    <div class="rounded-2xl bg-white px-4 py-4 text-center shadow-card ring-1 ring-navy-100/70 backdrop-blur">
                        <div class="text-3xl font-bold text-navy-700">{{ number_format($s['value']) }}</div>
                        <div class="mt-1 text-xs text-slate-500">{{ $s['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- เกมล่าสุด --}}
    <section class="container-app py-14">
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold text-navy-800">เกมที่เพิ่งลงล่าสุด</h2>
                <p class="mt-1 text-sm text-slate-500">อัปเดตโดยสมาชิกในชุมชน</p>
            </div>
            <a href="{{ route('games.index') }}" class="text-sm font-semibold text-navy-600 hover:text-accent">ดูทั้งหมด <i class="fa-solid fa-arrow-right ml-1"></i></a>
        </div>

        @if ($recentGames->isEmpty())
            <div class="card mt-6 p-10 text-center">
                <p class="text-slate-500">ยังไม่มีเกมในระบบ เป็นคนแรกที่ลงเกมกันเลย!</p>
                <a href="{{ route('games.create') }}" class="btn-primary mt-4">ลงเกมแรก</a>
            </div>
        @else
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($recentGames as $game)
                    <x-game-card :game="$game" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- แถบชวนร่วม --}}
    <section class="container-app pb-16">
        <div class="card overflow-hidden">
            <div class="grid items-center gap-6 p-8 sm:grid-cols-[1fr_auto] sm:p-10">
                <div>
                    <h3 class="text-xl font-bold text-navy-800">มีเกมที่อยากเก็บไว้ไหม?</h3>
                    <p class="mt-2 text-slate-600">สมัครสมาชิกฟรี แล้วบันทึกเกมของคุณพร้อมไฟล์ SGF ให้คนอื่นได้เรียนรู้</p>
                </div>
                @auth
                    <a href="{{ route('games.create') }}" class="btn-accent">ลงเกมใหม่</a>
                @else
                    <a href="{{ route('register') }}" class="btn-accent">สมัครสมาชิก</a>
                @endauth
            </div>
        </div>
    </section>
@endsection
