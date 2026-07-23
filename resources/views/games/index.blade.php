@extends('layouts.site')

@section('title', 'คลังเกม — SiamGoDB')
@section('meta_description', 'คลังเกมหมากล้อม (โกะ) ของนักกีฬาไทย — ค้นหาตามชื่อผู้เล่น รายการแข่ง หรือขนาดกระดาน พร้อมกระดานเดินหมากและไฟล์ SGF บน SiamGoDB')

@section('content')
<div class="container-app py-10">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-navy-800">คลังเกมหมากล้อม</h1>
            <p class="mt-1 text-sm text-slate-500">ค้นหาและเรียนรู้จากเกมของนักกีฬาไทย</p>
        </div>
        @auth
            <a href="{{ route('games.create') }}" class="btn-accent self-start"><i class="fa-solid fa-plus"></i>ลงเกมใหม่</a>
        @endauth
    </div>

    {{-- แถบค้นหา/กรอง (live search) --}}
    <form method="GET" action="{{ route('games.index') }}"
          data-live-search data-target="#games-results"
          class="card mt-6 flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="search" name="q" value="{{ $search }}" autocomplete="off"
                   placeholder="ค้นหาชื่อเกม ผู้เล่น หรือรายการแข่ง…" class="field-input pl-10">
            <span data-search-spinner class="hidden absolute right-3.5 top-1/2 -translate-y-1/2 text-navy-400">
                <i class="fa-solid fa-circle-notch fa-spin"></i>
            </span>
        </div>
        <select name="size" class="field-input sm:w-40">
            <option value="">ทุกขนาด</option>
            @foreach ([19, 13, 9] as $bs)
                <option value="{{ $bs }}" @selected((string) $size === (string) $bs)>{{ $bs }}×{{ $bs }}</option>
            @endforeach
        </select>
        <button class="btn-primary">ค้นหา</button>
        <button type="button" data-clear-search class="btn-ghost">ล้าง</button>
    </form>

    {{-- ผลลัพธ์ (สลับเนื้อหาด้วย AJAX) --}}
    <div id="games-results" data-ajax-region class="mt-6 transition-opacity">
        @include('games._results')
    </div>
</div>
@endsection
