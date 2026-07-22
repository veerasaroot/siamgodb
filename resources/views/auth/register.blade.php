<x-guest-layout>
    <h1 class="text-2xl font-bold text-navy-800">สมัครสมาชิก</h1>
    <p class="mt-1 text-sm text-slate-500">สร้างบัญชีฟรีเพื่อเริ่มลงเกมของคุณ</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label class="field-label" for="name">ชื่อที่แสดง</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   autocomplete="name" class="field-input" placeholder="เช่น สมชาย ใจดี">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <label class="field-label" for="email">อีเมล</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   autocomplete="username" class="field-input" placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label class="field-label" for="password">รหัสผ่าน</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="field-input" placeholder="อย่างน้อย 8 ตัวอักษร">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label class="field-label" for="password_confirmation">ยืนยันรหัสผ่าน</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   autocomplete="new-password" class="field-input" placeholder="พิมพ์รหัสผ่านอีกครั้ง">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <button class="btn-accent w-full">สมัครสมาชิก</button>

        <p class="text-center text-sm text-slate-500">
            มีบัญชีอยู่แล้ว?
            <a href="{{ route('login') }}" class="font-semibold text-navy-600 hover:text-accent">เข้าสู่ระบบ</a>
        </p>
    </form>
</x-guest-layout>
