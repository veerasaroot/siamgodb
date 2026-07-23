@extends('layouts.site')

@section('title', $name.' — นักเล่น SiamGoDB')
@section('meta_description', 'สถิติและเกมหมากล้อมทั้งหมดของ '.$name.($stats['rank'] ? ' (ระดับ '.$stats['rank'].')' : '').' — '.$stats['total'].' เกม ชนะ '.$stats['wins'].' บน SiamGoDB')

@section('content')
<div class="container-app py-8">
    <a href="{{ route('players.index') }}" class="text-sm font-medium text-navy-600 hover:text-accent"><i class="fa-solid fa-arrow-left mr-1.5"></i>กลับสู่รายชื่อนักเล่น</a>

    {{-- หัวโปรไฟล์ --}}
    @php $displayRank = $profile?->rank ?: $stats['rank']; @endphp
    <div class="card mt-4 overflow-hidden">
        <div class="relative bg-gradient-to-br from-navy-600 to-navy-700 p-6 text-white sm:p-8">
            @auth
                <a href="{{ route('players.edit', $name) }}" class="absolute right-4 top-4 rounded-full bg-white/15 px-3 py-1.5 text-xs font-medium ring-1 ring-white/20 hover:bg-white/25">
                    <i class="fa-solid fa-pen mr-1"></i>แก้ไขโปรไฟล์
                </a>
            @endauth
            <div class="flex items-center gap-5">
                <span class="grid h-20 w-20 shrink-0 place-items-center overflow-hidden rounded-2xl bg-white/15 text-3xl font-bold ring-1 ring-white/20">
                    @if ($profile?->avatarUrl())
                        <img src="{{ $profile->avatarUrl() }}" alt="{{ $name }}" class="h-full w-full object-cover">
                    @else
                        {{ mb_substr($name, 0, 1) }}
                    @endif
                </span>
                <div>
                    <h1 class="text-2xl font-bold sm:text-3xl">{{ $name }}</h1>
                    <div class="mt-2 flex flex-wrap items-center gap-2 text-sm">
                        @if ($displayRank)
                            <span class="chip bg-gold text-navy-800">ระดับ {{ $displayRank }}</span>
                        @endif
                        <span class="chip bg-white/15 text-white ring-1 ring-white/20">{{ $stats['total'] }} เกม</span>
                        @if ($stats['winRate'] !== null)
                            <span class="chip bg-white/15 text-white ring-1 ring-white/20">อัตราชนะ {{ $stats['winRate'] }}%</span>
                        @endif
                        @if ($profile?->country)
                            <span class="chip bg-white/15 text-white ring-1 ring-white/20"><i class="fa-solid fa-location-dot mr-1"></i>{{ $profile->country }}</span>
                        @endif
                    </div>
                    @if ($profile?->affiliation || $profile?->birth_year)
                        <p class="mt-2 text-sm text-navy-100">
                            @if ($profile->affiliation)<span><i class="fa-solid fa-people-group mr-1"></i>{{ $profile->affiliation }}</span>@endif
                            @if ($profile->affiliation && $profile->birth_year) · @endif
                            @if ($profile->birth_year)<span>เกิดปี {{ $profile->birth_year }}</span>@endif
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- แถบสถิติ --}}
        <div class="grid grid-cols-2 divide-x divide-y divide-navy-100/70 sm:grid-cols-4 sm:divide-y-0">
            @foreach ([
                ['ชนะ', $stats['wins'], 'text-teal'],
                ['แพ้', $stats['losses'], 'text-accent'],
                ['เล่นดำ', $stats['asBlack'], 'text-navy-800'],
                ['เล่นขาว', $stats['asWhite'], 'text-navy-800'],
            ] as [$label, $value, $color])
                <div class="px-4 py-5 text-center">
                    <div class="text-3xl font-bold {{ $color }}">{{ number_format($value) }}</div>
                    <div class="mt-1 text-xs text-slate-500">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>

    @if ($profile?->bio)
        <div class="card mt-6 p-6">
            <h2 class="mb-3 text-lg font-bold text-navy-800">ประวัติ</h2>
            <div class="whitespace-pre-line leading-relaxed text-slate-700">{{ $profile->bio }}</div>
        </div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
        {{-- เกมของนักเล่น --}}
        <div>
            <h2 class="mb-4 text-lg font-bold text-navy-800">เกมทั้งหมด ({{ $games->count() }})</h2>
            <div class="space-y-3">
                @foreach ($games as $game)
                    @php
                        $isBlack = $game->black_player === $name;
                        $r = strtoupper((string) $game->result);
                        $won = ($isBlack && str_starts_with($r, 'B+')) || (! $isBlack && str_starts_with($r, 'W+'));
                        $lost = ($isBlack && str_starts_with($r, 'W+')) || (! $isBlack && str_starts_with($r, 'B+'));
                        $opp = $isBlack ? $game->white_player : $game->black_player;
                    @endphp
                    <a href="{{ route('games.show', $game) }}" class="card flex items-center gap-4 p-4 transition hover:shadow-cardHover">
                        @if ($won)
                            <span class="chip shrink-0 bg-teal/10 text-teal">ชนะ</span>
                        @elseif ($lost)
                            <span class="chip shrink-0 bg-red-50 text-accent">แพ้</span>
                        @else
                            <span class="chip shrink-0 bg-navy-100 text-navy-600">—</span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium text-navy-800">{{ $game->title }}</p>
                            <p class="text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1">
                                    <span class="h-2.5 w-2.5 rounded-full {{ $isBlack ? 'bg-ink' : 'bg-white ring-1 ring-navy-300' }}"></span>
                                    {{ $isBlack ? 'ดำ' : 'ขาว' }}
                                </span>
                                · พบ {{ $opp }}
                                @if ($game->played_on) · {{ $game->played_on->format('j M Y') }}@endif
                            </p>
                        </div>
                        @if ($game->result)<span class="shrink-0 font-mono text-xs text-slate-400">{{ $game->result }}</span>@endif
                    </a>
                @endforeach
            </div>
        </div>

        {{-- คู่แข่งที่พบบ่อย --}}
        <aside>
            <div class="card p-5">
                <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-navy-500">คู่แข่งที่พบบ่อย</h3>
                @if (empty($opponents))
                    <p class="text-sm text-slate-400">ยังไม่มีข้อมูล</p>
                @else
                    <ul class="space-y-2">
                        @foreach ($opponents as $opp => $count)
                            <li class="flex items-center justify-between text-sm">
                                <a href="{{ route('players.show', $opp) }}" class="truncate font-medium text-navy-700 hover:text-accent">{{ $opp }}</a>
                                <span class="shrink-0 text-slate-400">{{ $count }} เกม</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </aside>
    </div>
</div>
@endsection
