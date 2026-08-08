<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiamGoDB — คลังฐานข้อมูลเกมหมากล้อมของคนไทย')</title>

    @include('partials.meta')

    <link rel="icon" type="image/png" href="/images/favicon.png">
    <link rel="apple-touch-icon" href="/images/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">

    <x-site-header />

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 bg-navy-800 text-navy-100">
        <div class="container-app py-10">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center">
                    <x-logo class="h-11" />
                </div>
                <nav class="flex flex-wrap gap-x-6 gap-y-2 text-sm">
                    <a href="{{ route('home') }}" class="hover:text-white">หน้าแรก</a>
                    <a href="{{ route('games.index') }}" class="hover:text-white">คลังเกม</a>
                    <a href="{{ route('players.index') }}" class="hover:text-white">นักเล่น</a>
                    <a href="{{ route('games.create') }}" class="hover:text-white">ลงเกมใหม่</a>
                    <a href="{{ route('katasensei') }}" class="hover:text-white">KataSensei</a>
                </nav>
            </div>
            <p class="mt-8 text-xs text-navy-300">
                © {{ date('Y') }} SiamGoDB · Made with love by Thai Go Community
            </p>
        </div>
    </footer>

    @stack('scripts')

    {{-- แจ้งเตือนด้วย SweetAlert2 (toast) --}}
    @if (session('status'))
        <script>
            document.addEventListener('DOMContentLoaded', () => window.siamToast?.fire({ icon: 'success', title: @json(session('status')) }));
        </script>
    @endif
    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => window.siamToast?.fire({ icon: 'error', title: @json(session('error')) }));
        </script>
    @endif
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => window.siamToast?.fire({ icon: 'error', title: 'กรุณาตรวจสอบข้อมูลที่กรอกอีกครั้ง' }));
        </script>
    @endif
</body>
</html>
