@extends('layouts.site')

@section('title', 'นักเล่น — SiamGoDB')
@section('meta_description', 'รายชื่อนักเล่นหมากล้อมไทยพร้อมสถิติ ระดับฝีมือ และจำนวนเกม — ค้นหาและดูโปรไฟล์นักเล่นแต่ละคนบน SiamGoDB')

@section('content')
<div class="container-app py-10">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-navy-800">นักเล่นหมากล้อม</h1>
        <p class="mt-1 text-sm text-slate-500">ค้นหานักเล่นและดูสถิติของแต่ละคน</p>
    </div>

    <form method="GET" action="{{ route('players.index') }}"
          data-live-search data-target="#players-results"
          class="card mb-6 flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="search" name="q" value="{{ $search }}" autocomplete="off"
                   placeholder="ค้นหาชื่อนักเล่น…" class="field-input pl-10">
            <span data-search-spinner class="hidden absolute right-3.5 top-1/2 -translate-y-1/2 text-navy-400">
                <i class="fa-solid fa-circle-notch fa-spin"></i>
            </span>
        </div>
        <button class="btn-primary">ค้นหา</button>
        <button type="button" data-clear-search class="btn-ghost">ล้าง</button>
    </form>

    {{-- ผลลัพธ์ (สลับเนื้อหาด้วย AJAX) --}}
    <div id="players-results" data-ajax-region class="transition-opacity">
        @include('players._results')
    </div>
</div>
@endsection
