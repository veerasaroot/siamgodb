@php $nav = [
    ['label' => 'หน้าแรก', 'route' => 'home', 'active' => request()->routeIs('home')],
    ['label' => 'คลังเกม', 'route' => 'games.index', 'active' => request()->routeIs('games.index') || request()->routeIs('games.show')],
    ['label' => 'นักเล่น', 'route' => 'players.index', 'active' => request()->routeIs('players.*')],
    ['label' => 'ลงเกมใหม่', 'route' => 'games.create', 'active' => request()->routeIs('games.create')],
    ['label' => 'KataSensei', 'route' => 'katasensei', 'active' => request()->routeIs('katasensei')],
]; @endphp

<header x-data="{ mobile: false }" class="sticky top-0 z-40 bg-navy-600 text-white shadow-lg shadow-navy-900/10">
    <div class="container-app">
        <div class="flex h-16 items-center justify-between gap-4">
            {{-- โลโก้ --}}
            <a href="{{ route('home') }}" class="flex items-center shrink-0">
                <x-logo class="h-9" />
            </a>

            {{-- เมนูหลัก (จอใหญ่) --}}
            <nav class="hidden md:flex items-center gap-1">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="rounded-full px-4 py-2 text-sm font-medium transition
                              {{ $item['active'] ? 'bg-white/15 text-white' : 'text-navy-100 hover:bg-white/10 hover:text-white' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- ส่วนบัญชีผู้ใช้ --}}
            <div class="hidden md:flex items-center gap-2">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-sm font-medium hover:bg-white/20 transition">
                                <span class="grid h-7 w-7 place-items-center rounded-full bg-gold text-navy-800 text-xs font-bold">
                                    {{ mb_substr(Auth::user()->name, 0, 1) }}
                                </span>
                                <span class="max-w-[8rem] truncate">{{ Auth::user()->name }}</span>
                                <i class="fa-solid fa-chevron-down text-xs opacity-70"></i>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <div class="px-4 py-2 text-xs text-slate-500 border-b border-slate-100">เข้าสู่ระบบในชื่อ</div>
                            <x-dropdown-link :href="route('dashboard')">แดชบอร์ดของฉัน</x-dropdown-link>
                            <x-dropdown-link :href="route('games.create')">ลงเกมใหม่</x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')">โปรไฟล์</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    ออกจากระบบ
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-medium text-navy-100 hover:text-white transition">เข้าสู่ระบบ</a>
                    <a href="{{ route('register') }}" class="btn-accent !py-2">สมัครสมาชิก</a>
                @endauth
            </div>

            {{-- ปุ่มเมนูมือถือ --}}
            <button @click="mobile = !mobile" class="md:hidden grid h-10 w-10 place-items-center rounded-lg hover:bg-white/10 text-xl" aria-label="เมนู">
                <i x-show="!mobile" class="fa-solid fa-bars"></i>
                <i x-show="mobile" x-cloak class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>

    {{-- เมนูมือถือ --}}
    <div x-show="mobile" x-cloak class="md:hidden border-t border-white/10 bg-navy-700">
        <div class="container-app py-3 space-y-1">
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ $item['active'] ? 'bg-white/15' : 'hover:bg-white/10' }}">{{ $item['label'] }}</a>
            @endforeach
            <div class="pt-2 mt-2 border-t border-white/10">
                @auth
                    <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-white/10">แดชบอร์ดของฉัน</a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-white/10">โปรไฟล์</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full text-left rounded-lg px-3 py-2 text-sm hover:bg-white/10">ออกจากระบบ</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-white/10">เข้าสู่ระบบ</a>
                    <a href="{{ route('register') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-gold">สมัครสมาชิก</a>
                @endauth
            </div>
        </div>
    </div>
</header>
