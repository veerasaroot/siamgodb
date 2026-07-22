@extends('layouts.site')

@section('title', 'แดชบอร์ดของฉัน — SiamGoDB')

@section('content')
<div class="container-app py-10">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-navy-800">แดชบอร์ดของฉัน</h1>
            <p class="mt-1 text-sm text-slate-500">สวัสดี {{ Auth::user()->name }} · คุณมี {{ $games->total() }} เกมในระบบ</p>
        </div>
        <a href="{{ route('games.create') }}" class="btn-accent self-start"><i class="fa-solid fa-plus"></i>ลงเกมใหม่</a>
    </div>

    @if ($games->isEmpty())
        <div class="card mt-8 p-12 text-center">
            <div class="mx-auto mb-4 grid h-14 w-14 place-items-center rounded-full bg-navy-50 text-2xl text-navy-400"><i class="fa-solid fa-chess-board"></i></div>
            <p class="text-slate-600">คุณยังไม่ได้ลงเกมใด ๆ</p>
            <a href="{{ route('games.create') }}" class="btn-primary mt-4">ลงเกมแรกของคุณ</a>
        </div>
    @else
        <div class="card mt-6 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-navy-50 text-left text-xs uppercase tracking-wide text-navy-500">
                    <tr>
                        <th class="px-4 py-3">เกม</th>
                        <th class="px-4 py-3 hidden sm:table-cell">ผู้เล่น</th>
                        <th class="px-4 py-3 hidden md:table-cell">วันที่</th>
                        <th class="px-4 py-3 text-right">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-navy-100/70">
                    @foreach ($games as $game)
                        <tr class="hover:bg-navy-50/40">
                            <td class="px-4 py-3">
                                <a href="{{ route('games.show', $game) }}" class="font-medium text-navy-700 hover:text-accent">{{ $game->title }}</a>
                                <div class="text-xs text-slate-400">{{ $game->board_size }}×{{ $game->board_size }} · {{ $game->winnerLabel() }}</div>
                            </td>
                            <td class="px-4 py-3 hidden sm:table-cell text-slate-600">
                                {{ $game->black_player }} <span class="text-slate-300">vs</span> {{ $game->white_player }}
                            </td>
                            <td class="px-4 py-3 hidden md:table-cell text-slate-500">{{ optional($game->played_on)->format('j M Y') ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('games.edit', $game) }}" class="rounded-lg px-2.5 py-1 text-xs font-medium text-navy-600 ring-1 ring-navy-100 hover:bg-navy-50">แก้ไข</a>
                                    <form method="POST" action="{{ route('games.destroy', $game) }}"
                                          data-confirm="ลบเกม “{{ $game->title }}” ออกจากระบบ? การกระทำนี้ย้อนกลับไม่ได้"
                                          data-confirm-title="ยืนยันการลบเกม">
                                        @csrf @method('DELETE')
                                        <button class="rounded-lg px-2.5 py-1 text-xs font-medium text-accent ring-1 ring-red-100 hover:bg-red-50">ลบ</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $games->links() }}</div>
    @endif
</div>
@endsection
