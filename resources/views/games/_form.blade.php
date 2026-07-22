{{-- ฟอร์มร่วมสำหรับสร้าง/แก้ไขเกม --}}
@csrf
@if (($mode ?? 'create') === 'edit')
    @method('PUT')
@endif

@if ($errors->any())
    <div class="rounded-xl bg-red-50 px-4 py-3 text-sm text-accent ring-1 ring-red-100">
        กรุณาตรวจสอบข้อมูลอีกครั้ง — มี {{ $errors->count() }} ช่องที่ต้องแก้ไข
    </div>
@endif

<div class="card p-6 space-y-5">
    <h2 class="text-sm font-semibold uppercase tracking-wide text-navy-500">ข้อมูลเกม</h2>

    <div>
        <label class="field-label" for="title">ชื่อเกม <span class="text-accent">*</span></label>
        <input id="title" name="title" value="{{ old('title', $game->title) }}" required
               placeholder="เช่น รอบชิงชนะเลิศ ชิงแชมป์ประเทศไทย 2568" class="field-input">
        <x-input-error :messages="$errors->get('title')" class="mt-1.5" />
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        {{-- ดำ --}}
        <div class="rounded-xl bg-ink/95 p-4 text-white">
            <div class="mb-2 flex items-center gap-2 text-sm font-semibold"><span class="h-3.5 w-3.5 rounded-full bg-white"></span> ผู้เล่นดำ</div>
            <div x-data="playerSearch('black_rank')" @click.outside="open = false" class="relative mb-2">
                <input id="black_player" name="black_player" x-ref="input" required autocomplete="off"
                       value="{{ old('black_player', $game->black_player) }}"
                       @input="onInput()" @focus="results.length && (open = true)"
                       placeholder="ค้นหาหรือพิมพ์ชื่อผู้เล่นดำ" class="field-input !bg-white/95">
                <x-player-suggestions />
            </div>
            <input id="black_rank" name="black_rank" value="{{ old('black_rank', $game->black_rank) }}"
                   placeholder="ระดับ เช่น 5d, 2k" class="field-input !bg-white/95">
            <x-input-error :messages="$errors->get('black_player')" class="mt-1.5 !text-red-200" />
        </div>
        {{-- ขาว --}}
        <div class="rounded-xl bg-navy-50 p-4 ring-1 ring-navy-100">
            <div class="mb-2 flex items-center gap-2 text-sm font-semibold text-navy-800"><span class="h-3.5 w-3.5 rounded-full bg-ink"></span> ผู้เล่นขาว</div>
            <div x-data="playerSearch('white_rank')" @click.outside="open = false" class="relative mb-2">
                <input id="white_player" name="white_player" x-ref="input" required autocomplete="off"
                       value="{{ old('white_player', $game->white_player) }}"
                       @input="onInput()" @focus="results.length && (open = true)"
                       placeholder="ค้นหาหรือพิมพ์ชื่อผู้เล่นขาว" class="field-input">
                <x-player-suggestions />
            </div>
            <input id="white_rank" name="white_rank" value="{{ old('white_rank', $game->white_rank) }}"
                   placeholder="ระดับ เช่น 3d, 1k" class="field-input">
            <x-input-error :messages="$errors->get('white_player')" class="mt-1.5" />
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label class="field-label" for="result">ผลการแข่งขัน</label>
            <input id="result" name="result" value="{{ old('result', $game->result) }}"
                   placeholder="B+R, W+3.5" class="field-input">
        </div>
        <div>
            <label class="field-label" for="board_size">ขนาดกระดาน <span class="text-accent">*</span></label>
            <select id="board_size" name="board_size" class="field-input">
                @foreach ([19, 13, 9] as $bs)
                    <option value="{{ $bs }}" @selected((string) old('board_size', $game->board_size) === (string) $bs)>{{ $bs }}×{{ $bs }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="field-label" for="komi">โคมิ (komi)</label>
            <input id="komi" name="komi" type="number" step="0.5" value="{{ old('komi', $game->komi) }}"
                   placeholder="6.5" class="field-input">
        </div>
        <div>
            <label class="field-label" for="handicap">หมากต่อ</label>
            <input id="handicap" name="handicap" type="number" min="0" max="9" value="{{ old('handicap', $game->handicap) }}"
                   placeholder="0" class="field-input">
        </div>
    </div>
</div>

<div class="card p-6 space-y-5">
    <h2 class="text-sm font-semibold uppercase tracking-wide text-navy-500">รายการแข่งขัน (ไม่บังคับ)</h2>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="field-label" for="event">ชื่อรายการ</label>
            <input id="event" name="event" value="{{ old('event', $game->event) }}"
                   placeholder="เช่น Thailand Open" class="field-input">
        </div>
        <div>
            <label class="field-label" for="round">รอบ</label>
            <input id="round" name="round" value="{{ old('round', $game->round) }}"
                   placeholder="เช่น รอบชิงชนะเลิศ" class="field-input">
        </div>
        <div>
            <label class="field-label" for="played_on">วันที่แข่ง</label>
            <input id="played_on" name="played_on" type="date"
                   value="{{ old('played_on', optional($game->played_on)->format('Y-m-d')) }}" class="field-input">
        </div>
        <div>
            <label class="field-label" for="location">สถานที่</label>
            <input id="location" name="location" value="{{ old('location', $game->location) }}"
                   placeholder="เช่น กรุงเทพฯ" class="field-input">
        </div>
    </div>
</div>

<div class="card p-6 space-y-5">
    <h2 class="text-sm font-semibold uppercase tracking-wide text-navy-500">บันทึกเกม (SGF)</h2>

    <div data-sgf-editor data-initial-sgf="{{ old('sgf', $game->sgf) }}" class="space-y-5">
        {{-- อัปโหลดไฟล์ SGF --}}
        <div>
            <label class="field-label">อัปโหลดไฟล์ SGF
                <span class="font-normal text-slate-400">— ระบบจะดึงชื่อผู้เล่น ระดับ ผล ฯลฯ มาเติมให้อัตโนมัติ</span>
            </label>
            <label class="flex cursor-pointer flex-wrap items-center gap-3 rounded-xl border border-dashed border-navy-200 bg-navy-50/50 px-4 py-3 hover:bg-navy-50">
                <span class="btn-ghost !py-1.5 text-xs"><i class="fa-solid fa-file-arrow-up mr-1"></i> เลือกไฟล์ .sgf</span>
                <span data-editor="filename" class="text-sm text-slate-400">ยังไม่ได้เลือกไฟล์</span>
                <input type="file" accept=".sgf,application/x-go-sgf" data-sgf-file class="hidden">
            </label>
        </div>

        {{-- ตัวแก้ไขกระดาน (คลิกวางหมาก) --}}
        <label class="field-label">กระดาน — คลิกเพื่อวางหมาก หรือแก้ไขจากไฟล์ที่อัปโหลด</label>
        <div class="grid gap-5 sm:grid-cols-[minmax(0,20rem)_1fr] sm:items-start">
            <div class="goban p-3 w-full max-w-xs">
                <canvas data-editor-canvas class="block w-full cursor-pointer" style="aspect-ratio: 1 / 1;"></canvas>
            </div>
            <div class="space-y-3">
                <p class="text-sm font-medium text-navy-800"><span data-editor="turn"></span></p>
                <p class="text-xs text-slate-500"><span data-editor="counter">0 ตา</span> · คลิกบนกระดานเพื่อวางหมากสลับดำ–ขาว</p>
                <div class="flex flex-wrap gap-2">
                    <button type="button" data-editor="undo" class="btn-ghost !py-1.5 text-xs"><i class="fa-solid fa-rotate-left mr-1"></i>ย้อนกลับ</button>
                    <button type="button" data-editor="pass" class="btn-ghost !py-1.5 text-xs">ผ่าน (pass)</button>
                    <button type="button" data-editor="clear" class="btn !py-1.5 text-xs bg-red-50 text-accent ring-1 ring-red-100 hover:bg-red-100"><i class="fa-solid fa-trash mr-1"></i>ล้างกระดาน</button>
                </div>
                <p class="text-xs text-slate-400">SGF จะถูกบันทึกอัตโนมัติจากกระดานเมื่อกดบันทึกเกม</p>
            </div>
        </div>
        {{-- ช่องเก็บ SGF จริง (ซ่อนไว้ ตัวแก้ไขเป็นผู้เขียนค่า) --}}
        <textarea id="sgf" name="sgf" class="hidden">{{ old('sgf', $game->sgf) }}</textarea>
    </div>

    <div>
        <label class="field-label" for="description">รายละเอียด / บทวิเคราะห์</label>
        <textarea id="description" name="description" rows="5"
                  placeholder="เล่าที่มาของเกม จุดสำคัญ หรือบทวิเคราะห์…" class="field-input">{{ old('description', $game->description) }}</textarea>
    </div>
</div>

<div class="flex items-center justify-end gap-3">
    <a href="{{ url()->previous() }}" class="btn-ghost">ยกเลิก</a>
    <button class="btn-accent">{{ ($mode ?? 'create') === 'edit' ? 'บันทึกการแก้ไข' : 'บันทึกเกม' }}</button>
</div>
