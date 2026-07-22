<x-guest-layout>
    <h1 class="text-2xl font-bold text-navy-800">เข้าสู่ระบบ</h1>
    <p class="mt-1 text-sm text-slate-500">ยินดีต้อนรับกลับมา <i class="fa-regular fa-hand ml-0.5 text-gold"></i></p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label class="field-label" for="email">อีเมล</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   autocomplete="username" class="field-input" placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label class="field-label" for="password">รหัสผ่าน</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="field-input" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-navy-200 text-navy-600 focus:ring-navy-300">
                จดจำฉันไว้
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-navy-600 hover:text-accent">ลืมรหัสผ่าน?</a>
            @endif
        </div>

        <button class="btn-accent w-full">เข้าสู่ระบบ</button>

        <p class="text-center text-sm text-slate-500">
            ยังไม่มีบัญชี?
            <a href="{{ route('register') }}" class="font-semibold text-navy-600 hover:text-accent">สมัครสมาชิก</a>
        </p>
    </form>
</x-guest-layout>
