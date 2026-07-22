<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SiamGoDB — ฐานข้อมูลโกะไทย' }}</title>

    @include('partials.meta')

    <link rel="icon" type="image/png" href="/images/favicon.png">
    <link rel="apple-touch-icon" href="/images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">
        {{-- แผงซ้าย: แบรนด์ --}}
        <div class="relative hidden overflow-hidden bg-gradient-to-br from-navy-600 to-navy-800 p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="absolute inset-0 opacity-[0.12]"
                 style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 34px 34px;"></div>
            <a href="{{ route('home') }}" class="relative flex items-center">
                <x-logo class="h-11" />
            </a>
            <div class="relative">
                <h2 class="text-3xl font-bold leading-snug">คลังเกมหมากล้อม<br>ของคนไทย</h2>
                <p class="mt-4 max-w-sm text-navy-100">เข้าร่วมชุมชนเพื่อบันทึก ค้นหา และศึกษาเกมโกะไปด้วยกัน</p>
            </div>
            <div class="relative flex justify-center">
                <div class="goban p-5" style="width: 260px; height: 260px;"><x-demo-goban /></div>
            </div>
        </div>

        {{-- แผงขวา: ฟอร์ม --}}
        <div class="flex flex-col justify-center bg-sky px-6 py-12 sm:px-12">
            <div class="mx-auto w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 flex items-center lg:hidden">
                    <img src="/images/siamgodblogo2-black.png" alt="SiamGoDB — ฐานข้อมูลหมากล้อมเพื่อคนไทย" class="h-10 w-auto">
                </a>
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
