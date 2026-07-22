{{-- ผลลัพธ์การค้นหาเกม (ใช้ทั้งการโหลดปกติและ AJAX) --}}
<div class="mb-4 text-sm text-slate-500">
    พบ <span class="font-semibold text-navy-700">{{ number_format($games->total()) }}</span> เกม
    @if ($search !== '') สำหรับ “{{ $search }}” @endif
</div>

@if ($games->isEmpty())
    <div class="card p-12 text-center">
        <div class="mx-auto mb-4 grid h-14 w-14 place-items-center rounded-full bg-navy-50 text-2xl text-navy-400"><i class="fa-solid fa-magnifying-glass"></i></div>
        <p class="text-slate-600">ไม่พบเกมที่ตรงกับเงื่อนไข</p>
        @auth
            <a href="{{ route('games.create') }}" class="btn-primary mt-4">ลงเกมใหม่</a>
        @endauth
    </div>
@else
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($games as $game)
            <x-game-card :game="$game" />
        @endforeach
    </div>

    <div class="mt-8">
        {{ $games->links() }}
    </div>
@endif
