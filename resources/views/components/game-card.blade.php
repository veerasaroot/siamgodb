@props(['game'])

@php
    $win = $game->winnerLabel();
    $badge = str_contains($win, 'ดำ') ? 'bg-ink text-white'
        : (str_contains($win, 'ขาว') ? 'bg-white text-ink ring-1 ring-navy-200' : 'bg-navy-100 text-navy-700');
@endphp

<a href="{{ route('games.show', $game) }}"
   class="card group flex flex-col p-5 transition hover:-translate-y-0.5 hover:shadow-cardHover">
    <div class="flex items-start justify-between gap-3">
        <h3 class="font-semibold text-navy-800 leading-snug group-hover:text-accent">{{ $game->title }}</h3>
        <span class="chip shrink-0 {{ $badge }}">{{ $win }}</span>
    </div>

    <div class="mt-4 flex items-center gap-3 text-sm">
        <span class="flex items-center gap-1.5">
            <span class="h-3 w-3 rounded-full bg-ink ring-1 ring-black/20"></span>
            <span class="font-medium text-ink">{{ $game->black_player }}</span>
            @if ($game->black_rank)<span class="text-xs text-slate-400">{{ $game->black_rank }}</span>@endif
        </span>
        <span class="text-slate-300">vs</span>
        <span class="flex items-center gap-1.5">
            <span class="h-3 w-3 rounded-full bg-white ring-1 ring-navy-300"></span>
            <span class="font-medium text-ink">{{ $game->white_player }}</span>
            @if ($game->white_rank)<span class="text-xs text-slate-400">{{ $game->white_rank }}</span>@endif
        </span>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
        @if ($game->event)<span class="truncate"><i class="fa-solid fa-trophy mr-1 text-gold"></i>{{ $game->event }}</span>@endif
        @if ($game->played_on)<span><i class="fa-regular fa-calendar mr-1"></i>{{ $game->played_on->format('j M Y') }}</span>@endif
        <span><i class="fa-solid fa-table-cells mr-1"></i>{{ $game->board_size }}×{{ $game->board_size }}</span>
    </div>

    <div class="mt-4 flex items-center justify-between border-t border-navy-100/70 pt-3 text-xs text-slate-400">
        <span>โดย {{ $game->user?->name ?? 'ไม่ระบุ' }}</span>
        @if ($game->result)<span class="font-mono text-slate-500">{{ $game->result }}</span>@endif
    </div>
</a>
