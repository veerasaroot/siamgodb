@extends('layouts.site')

@section('title', $game->title.' — SiamGoDB')
@section('og_type', 'article')
@section('meta_description', $game->black_player.' ('.($game->black_rank ?: '-').') พบ '.$game->white_player.' ('.($game->white_rank ?: '-').')'.($game->event ? ' · '.$game->event : '').' · ผล '.$game->winnerLabel().'. ดูกระดานเดินหมากและดาวน์โหลดไฟล์ SGF ที่ SiamGoDB')

@section('content')
<div class="container-app py-8">
    {{-- เส้นทางกลับ --}}
    <div class="mb-5 flex items-center justify-between">
        <a href="{{ route('games.index') }}" class="text-sm font-medium text-navy-600 hover:text-accent"><i class="fa-solid fa-arrow-left mr-1.5"></i>กลับสู่คลังเกม</a>
        @can('update', $game)
            <div class="flex gap-2">
                <a href="{{ route('games.edit', $game) }}" class="btn-ghost !py-1.5 text-xs">แก้ไข</a>
                <form method="POST" action="{{ route('games.destroy', $game) }}"
                      data-confirm="ลบเกม “{{ $game->title }}” ออกจากระบบ? การกระทำนี้ย้อนกลับไม่ได้"
                      data-confirm-title="ยืนยันการลบเกม">
                    @csrf @method('DELETE')
                    <button class="btn !py-1.5 text-xs bg-red-50 text-accent ring-1 ring-red-100 hover:bg-red-100">ลบ</button>
                </form>
            </div>
        @endcan
    </div>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
        {{-- คอลัมน์ซ้าย: กระดาน + คำอธิบาย --}}
        <div class="space-y-6">
            <div class="card p-5">
                @if (trim((string) $game->sgf) !== '')
                    <div data-goban data-sgf="{{ $game->sgf }}" tabindex="0" class="focus:outline-none">
                        <div class="goban p-3 mx-auto w-full max-w-[70vh]">
                            <canvas class="block w-full" style="aspect-ratio: 1 / 1;"></canvas>
                        </div>
                        <div class="mt-4 flex items-center justify-center gap-2">
                            <button data-nav="first" class="nav-btn" aria-label="ตาแรก"><i class="fa-solid fa-backward-step"></i></button>
                            <button data-nav="prev" class="nav-btn" aria-label="ตาก่อนหน้า"><i class="fa-solid fa-chevron-left"></i></button>
                            <span data-role="counter" class="min-w-[7rem] text-center text-sm font-medium text-navy-700">ตาที่ 0 / 0</span>
                            <button data-nav="next" class="nav-btn" aria-label="ตาถัดไป"><i class="fa-solid fa-chevron-right"></i></button>
                            <button data-nav="last" class="nav-btn" aria-label="ตาสุดท้าย"><i class="fa-solid fa-forward-step"></i></button>
                        </div>
                        <p data-role="comment" class="mt-3 hidden rounded-xl bg-navy-50 px-4 py-3 text-sm text-navy-800"></p>
                        <p class="mt-2 text-center text-xs text-slate-400">ใช้ปุ่มลูกศร <i class="fa-solid fa-chevron-left"></i> <i class="fa-solid fa-chevron-right"></i> เพื่อเดินหมากทีละตา</p>
                    </div>
                @else
                    <div class="grid place-items-center py-12 text-center">
                        <div class="goban p-6" style="width: 260px; height: 260px;"><x-demo-goban /></div>
                        <p class="mt-4 text-sm text-slate-500">เกมนี้ยังไม่มีไฟล์ SGF สำหรับแสดงกระดาน</p>
                    </div>
                @endif
            </div>

            @if ($game->description)
                <div class="card p-6">
                    <h2 class="mb-3 text-lg font-bold text-navy-800">รายละเอียด / บทวิเคราะห์</h2>
                    <div class="prose-sm whitespace-pre-line text-slate-700 leading-relaxed">{{ $game->description }}</div>
                </div>
            @endif
        </div>

        {{-- คอลัมน์ขวา: ข้อมูลเกม --}}
        <aside class="space-y-6">
            <div class="card p-6">
                <h1 class="text-2xl font-bold leading-tight text-navy-800">{{ $game->title }}</h1>
                @if ($game->event)
                    <p class="mt-1 text-sm text-slate-500"><i class="fa-solid fa-trophy mr-1 text-gold"></i>{{ $game->event }}@if ($game->round) · {{ $game->round }}@endif</p>
                @endif

                {{-- ผู้เล่น --}}
                <div class="mt-5 space-y-3">
                    <div class="flex items-center justify-between rounded-xl bg-ink px-4 py-3 text-white">
                        <a href="{{ route('players.show', $game->black_player) }}" class="flex items-center gap-2 hover:text-gold">
                            <span class="h-4 w-4 rounded-full bg-white/90"></span>
                            <span class="font-semibold">{{ $game->black_player }}</span>
                        </a>
                        <span class="text-sm text-white/70">ดำ {{ $game->black_rank }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-white px-4 py-3 ring-1 ring-navy-200">
                        <a href="{{ route('players.show', $game->white_player) }}" class="flex items-center gap-2 text-ink hover:text-accent">
                            <span class="h-4 w-4 rounded-full bg-ink"></span>
                            <span class="font-semibold">{{ $game->white_player }}</span>
                        </a>
                        <span class="text-sm text-slate-500">ขาว {{ $game->white_rank }}</span>
                    </div>
                </div>

                {{-- ผลการแข่งขัน --}}
                <div class="mt-4 flex items-center justify-between rounded-xl bg-navy-50 px-4 py-3">
                    <span class="text-sm text-navy-700">ผลการแข่งขัน</span>
                    <span class="font-semibold text-navy-800">
                        {{ $game->winnerLabel() }}
                        @if ($game->result)<span class="ml-1 font-mono text-sm text-slate-500">({{ $game->result }})</span>@endif
                    </span>
                </div>
            </div>

            {{-- ข้อมูลทางเทคนิค --}}
            <div class="card divide-y divide-navy-100/70 p-2 text-sm">
                @php $meta = array_filter([
                    'ขนาดกระดาน' => $game->board_size.'×'.$game->board_size,
                    'โคมิ (komi)' => $game->komi !== null ? rtrim(rtrim((string) $game->komi, '0'), '.') : null,
                    'หมากต่อ (handicap)' => $game->handicap ? $game->handicap.' หมาก' : null,
                    'วันที่แข่ง' => $game->played_on?->format('j F Y'),
                    'สถานที่' => $game->location,
                ]); @endphp
                @foreach ($meta as $k => $v)
                    <div class="flex items-center justify-between px-3 py-2.5">
                        <span class="text-slate-500">{{ $k }}</span>
                        <span class="font-medium text-navy-800">{{ $v }}</span>
                    </div>
                @endforeach
            </div>

            <div class="card p-4 text-xs text-slate-400">
                ลงข้อมูลโดย <span class="font-medium text-navy-600">{{ $game->user?->name ?? 'ไม่ระบุ' }}</span>
                · {{ $game->created_at->format('j M Y') }} · {{ number_format($game->views) }} ครั้งที่เปิดดู
                @if (trim((string) $game->sgf) !== '')
                    <a href="data:application/x-go-sgf;charset=utf-8,{{ rawurlencode($game->sgf) }}" download="{{ $game->slug }}.sgf"
                       class="mt-3 block text-center btn-ghost !py-2 text-xs"><i class="fa-solid fa-download mr-1"></i>ดาวน์โหลดไฟล์ SGF</a>
                @endif
            </div>
        </aside>
    </div>
</div>
@endsection
