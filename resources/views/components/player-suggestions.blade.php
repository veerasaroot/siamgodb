{{-- ดรอปดาวน์ผลการค้นหาผู้เล่น (ใช้ภายใน x-data="playerSearch(...)") --}}
<div x-show="open" x-cloak x-transition.opacity
     class="absolute z-30 mt-1 w-full overflow-hidden rounded-xl bg-white text-ink shadow-cardHover ring-1 ring-navy-100">
    <template x-if="loading">
        <div class="px-4 py-3 text-sm text-slate-400"><i class="fa-solid fa-circle-notch fa-spin mr-1"></i> กำลังค้นหา…</div>
    </template>
    <template x-for="p in results" :key="p.name">
        <button type="button" @click="choose(p)"
                class="flex w-full items-center justify-between gap-2 px-4 py-2.5 text-left text-sm hover:bg-navy-50">
            <span class="flex items-center gap-2">
                <span class="grid h-6 w-6 shrink-0 place-items-center overflow-hidden rounded-full bg-navy-600 text-[10px] font-bold text-white">
                    <template x-if="p.avatar"><img :src="p.avatar" alt="" class="h-full w-full object-cover"></template>
                    <template x-if="!p.avatar"><span x-text="p.name.charAt(0)"></span></template>
                </span>
                <span class="font-medium text-navy-800" x-text="p.name"></span>
            </span>
            <span class="shrink-0 text-xs text-slate-400">
                <span x-show="p.rank" class="font-medium text-navy-600" x-text="p.rank"></span>
                <span x-text="' · ' + p.games + ' เกม'"></span>
            </span>
        </button>
    </template>
    <template x-if="showAdd">
        <button type="button" @click="addNew()"
                class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm text-accent hover:bg-red-50">
            <i class="fa-solid fa-plus"></i> เพิ่มผู้เล่นใหม่ “<span x-text="query"></span>”
        </button>
    </template>
</div>
