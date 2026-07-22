@extends('layouts.site')

@section('title', 'โปรไฟล์ — SiamGoDB')

@section('content')
<div class="container-app py-10">
    <h1 class="text-3xl font-bold text-navy-800">โปรไฟล์</h1>
    <p class="mt-1 text-sm text-slate-500">จัดการข้อมูลบัญชีและความปลอดภัยของคุณ</p>

    <div class="mt-6 max-w-2xl space-y-6">
        <div class="card p-6 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="card p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </div>
        <div class="card p-6 sm:p-8">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
