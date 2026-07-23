{{-- ผลลัพธ์การค้นหานักเล่น (ใช้ทั้งการโหลดปกติและ AJAX) --}}
<div class="mb-4 text-sm text-slate-500">
    พบ <span class="font-semibold text-navy-700">{{ number_format($totalPlayers) }}</span> คน
    @if ($search !== '') สำหรับ “{{ $search }}” @endif
</div>

@if ($players->isEmpty())
    <div class="card p-12 text-center">
        <div class="mx-auto mb-4 grid h-14 w-14 place-items-center rounded-full bg-navy-50 text-2xl text-navy-400"><i class="fa-solid fa-magnifying-glass"></i></div>
        <p class="text-slate-600">ไม่พบนักเล่นที่ตรงกับเงื่อนไข</p>
    </div>
@else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($players as $p)
            <a href="{{ route('players.show', $p['name']) }}"
               class="card group flex items-center gap-4 p-4 transition hover:-translate-y-0.5 hover:shadow-cardHover">
                <span class="grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-full bg-navy-600 text-lg font-bold text-white">
                    @if (! empty($p['avatar']))
                        <img src="{{ $p['avatar'] }}" alt="{{ $p['name'] }}" class="h-full w-full object-cover">
                    @else
                        {{ mb_substr($p['name'], 0, 1) }}
                    @endif
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold text-navy-800 group-hover:text-accent">{{ $p['name'] }}</p>
                    <p class="text-xs text-slate-500">
                        @if ($p['rank'])<span class="font-medium text-navy-600">{{ $p['rank'] }}</span> · @endif
                        {{ $p['games'] }} เกม · ชนะ {{ $p['wins'] }}
                    </p>
                </div>
                <span class="text-slate-300 group-hover:text-accent"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        @endforeach
    </div>
@endif
