@extends('layouts.site')

@section('title', 'ลงเกมใหม่ — SiamGoDB')

@section('content')
<div class="container-app py-10">
    <div class="mb-6">
        <a href="{{ route('games.index') }}" class="text-sm font-medium text-navy-600 hover:text-accent"><i class="fa-solid fa-arrow-left mr-1.5"></i>กลับสู่คลังเกม</a>
        <h1 class="mt-2 text-3xl font-bold text-navy-800">ลงเกมใหม่</h1>
        <p class="mt-1 text-sm text-slate-500">กรอกข้อมูลเกมหมากล้อมเพื่อเพิ่มเข้าสู่คลัง</p>
    </div>

    <form method="POST" action="{{ route('games.store') }}" class="space-y-6">
        @include('games._form', ['mode' => 'create'])
    </form>
</div>
@endsection
