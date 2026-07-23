@extends('layouts.site')

@section('title', 'แก้ไขข้อมูล '.$name.' — SiamGoDB')

@section('content')
<div class="container-app py-10">
    <a href="{{ route('players.show', $name) }}" class="text-sm font-medium text-navy-600 hover:text-accent"><i class="fa-solid fa-arrow-left mr-1.5"></i>กลับไปหน้าโปรไฟล์</a>
    <h1 class="mt-2 text-3xl font-bold text-navy-800">แก้ไขข้อมูลนักเล่น</h1>
    <p class="mt-1 text-sm text-slate-500">อัปเดตชื่อ รูปโปรไฟล์ และข้อมูลอื่น ๆ ของ {{ $name }}</p>

    @if ($errors->any())
        <div class="mt-6 rounded-xl bg-red-50 px-4 py-3 text-sm text-accent ring-1 ring-red-100">
            กรุณาตรวจสอบข้อมูลอีกครั้ง — มี {{ $errors->count() }} ช่องที่ต้องแก้ไข
        </div>
    @endif

    <form method="POST" action="{{ route('players.update', $name) }}" enctype="multipart/form-data" class="mt-6 max-w-2xl space-y-6">
        @csrf
        @method('PUT')

        {{-- รูปโปรไฟล์ --}}
        <div class="card p-6"
             x-data="{
                preview: @js($player->avatarUrl()),
                remove: false,
                pick(e) { const f = e.target.files[0]; if (f) { this.preview = URL.createObjectURL(f); this.remove = false; } },
                clear() { this.preview = null; this.remove = true; $refs.file.value = ''; }
             }">
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wide text-navy-500">รูปโปรไฟล์</h2>
            <div class="flex items-center gap-5">
                <div class="grid h-24 w-24 shrink-0 place-items-center overflow-hidden rounded-2xl bg-navy-600 text-3xl font-bold text-white ring-1 ring-navy-100">
                    <template x-if="preview">
                        <img :src="preview" alt="" class="h-full w-full object-cover">
                    </template>
                    <template x-if="!preview">
                        <span>{{ mb_substr($name, 0, 1) }}</span>
                    </template>
                </div>
                <div class="space-y-2">
                    <label class="btn-ghost cursor-pointer !py-2 text-xs">
                        <i class="fa-solid fa-image mr-1"></i> เลือกรูป
                        <input type="file" name="avatar" accept="image/*" x-ref="file" @change="pick($event)" class="hidden">
                    </label>
                    <button type="button" x-show="preview" @click="clear()" class="btn !py-2 text-xs bg-red-50 text-accent ring-1 ring-red-100 hover:bg-red-100">
                        <i class="fa-solid fa-trash mr-1"></i> ลบรูป
                    </button>
                    <p class="text-xs text-slate-400">รองรับ JPG/PNG/WebP ขนาดไม่เกิน 4MB</p>
                </div>
            </div>
            <input type="hidden" name="remove_avatar" :value="remove ? 1 : 0">
            <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
        </div>

        {{-- ข้อมูลนักเล่น --}}
        <div class="card p-6 space-y-5">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-navy-500">ข้อมูลนักเล่น</h2>

            <div>
                <label class="field-label" for="name">ชื่อนักเล่น <span class="text-accent">*</span></label>
                <input id="name" name="name" value="{{ old('name', $player->name ?? $name) }}" required class="field-input">
                <p class="mt-1 text-xs text-slate-400">หากเปลี่ยนชื่อ ระบบจะอัปเดตชื่อในทุกเกมที่เกี่ยวข้องให้อัตโนมัติ</p>
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="field-label" for="rank">ระดับฝีมือ</label>
                    <input id="rank" name="rank" value="{{ old('rank', $player->rank) }}" placeholder="เช่น 6d, 2k" class="field-input">
                </div>
                <div>
                    <label class="field-label" for="birth_year">ปีเกิด (ค.ศ.)</label>
                    <input id="birth_year" name="birth_year" type="number" min="1900" max="{{ date('Y') }}"
                           value="{{ old('birth_year', $player->birth_year) }}" placeholder="1998" class="field-input">
                    <x-input-error :messages="$errors->get('birth_year')" class="mt-1.5" />
                </div>
                <div>
                    <label class="field-label" for="country">ประเทศ / สัญชาติ</label>
                    <input id="country" name="country" value="{{ old('country', $player->country) }}" placeholder="เช่น ไทย" class="field-input">
                </div>
            </div>

            <div>
                <label class="field-label" for="affiliation">สังกัด / ชมรม</label>
                <input id="affiliation" name="affiliation" value="{{ old('affiliation', $player->affiliation) }}" placeholder="เช่น ชมรมหมากล้อมจุฬาฯ" class="field-input">
            </div>

            <div>
                <label class="field-label" for="bio">ประวัติ / เกี่ยวกับนักเล่น</label>
                <textarea id="bio" name="bio" rows="5" placeholder="เล่าประวัติ ผลงาน หรือสไตล์การเล่น…" class="field-input">{{ old('bio', $player->bio) }}</textarea>
                <x-input-error :messages="$errors->get('bio')" class="mt-1.5" />
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('players.show', $name) }}" class="btn-ghost">ยกเลิก</a>
            <button class="btn-accent">บันทึกข้อมูล</button>
        </div>
    </form>
</div>
@endsection
