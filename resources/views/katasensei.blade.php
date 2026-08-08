@extends('layouts.site')

@section('title', 'KataSensei — โปรแกรมรีวิวเกมหมากล้อมด้วย KataGo + Gemma 4')

@section('meta_description', 'KataSensei คือโปรแกรมรีวิวเกมหมากล้อม (โกะ) บนเดสก์ท็อป ใช้ KataGo วิเคราะห์กระดานแล้วให้โมเดล Gemma 4 อธิบายความผิดพลาดเป็นภาษาคน ทั้งไทยและอังกฤษ ทำงานในเครื่องแบบออฟไลน์ ดาวน์โหลดฟรี')

@php
    $releaseUrl = 'https://github.com/veerasaroot/katasensei/releases/tag/v1.0.0';
    $repoUrl = 'https://github.com/veerasaroot/katasensei';
    $setupUrl = 'https://github.com/veerasaroot/katasensei/releases/download/v1.0.0/KataSensei-Setup-1.0.0.exe';
    $engineUrl = 'https://github.com/veerasaroot/katasensei/releases/download/v1.0.0/katasensei-engine-v1.0.0.zip';
@endphp

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-sky text-ink">
        <img src="/images/bg.png" alt="" aria-hidden="true"
             class="pointer-events-none select-none absolute top-0 right-0 z-0 w-[55%] max-w-2xl opacity-80">
        <div class="absolute inset-0 z-0 bg-gradient-to-r from-sky via-sky/85 to-transparent"></div>

        <div class="container-app relative z-10 grid items-center gap-10 py-16 sm:py-20 lg:grid-cols-[1.1fr_1fr]">
            <div>
                <span class="chip bg-navy-600/10 text-navy-700 ring-1 ring-navy-600/15">
                    <span class="h-2 w-2 rounded-full bg-gold"></span>
                    เครื่องมือสำหรับนักหมากล้อม
                </span>
                <h1 class="mt-5 text-4xl font-bold leading-tight text-navy-800 sm:text-5xl">
                    Kata<span class="text-accent">Sensei</span>
                </h1>
                <p class="mt-3 text-lg font-semibold text-navy-700">
                    รีวิวเกมหมากล้อมด้วย KataGo แล้วให้ AI อธิบายเป็นภาษาคน
                </p>
                <p class="mt-4 max-w-xl text-slate-600">
                    KataGo บอกได้ว่าหมากตานั้น “แย่” แต่ไม่ได้บอกว่า <em>เกิดอะไรขึ้นบนกระดาน</em>
                    KataSensei ดึงข้อเท็จจริงเหล่านั้นออกมา — หมู่ไหนที่กำลังเสี่ยง เขตแดนหายไปตรงไหน
                    และคนระดับเดียวกับคุณเขาเดินตาไหน — แล้วส่งให้โมเดลภาษา Gemma 4
                    ที่ทำงานอยู่ในเครื่องเรียบเรียงออกมาเป็นคำอธิบายสั้น ๆ ทั้งภาษาไทยและอังกฤษ
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ $releaseUrl }}" target="_blank" rel="noopener noreferrer" class="btn-accent text-base">
                        <i class="fa-solid fa-download"></i> ดาวน์โหลด KataSensei v1.0.0
                    </a>
                    <a href="{{ $repoUrl }}" target="_blank" rel="noopener noreferrer" class="btn-ghost text-base">
                        <i class="fa-brands fa-github"></i> ดูซอร์สโค้ดบน GitHub
                    </a>
                </div>

                <p class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-1 text-xs text-slate-500">
                    <span><i class="fa-brands fa-windows mr-1"></i> Windows 64-bit</span>
                    <span><i class="fa-solid fa-tag mr-1"></i> เวอร์ชัน 1.0.0</span>
                    <span><i class="fa-solid fa-code-branch mr-1"></i> โอเพนซอร์ส ใช้งานฟรี</span>
                    <span><i class="fa-solid fa-plug-circle-xmark mr-1"></i> ทำงานออฟไลน์ ไม่ส่งข้อมูลออกจากเครื่อง</span>
                </p>
            </div>

            {{-- ตัวอย่างผลการรีวิว --}}
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-navy-100/70 px-5 py-3">
                    <div class="flex items-center gap-2 text-sm font-semibold text-navy-800">
                        <i class="fa-solid fa-wand-magic-sparkles text-accent"></i> ตัวอย่างคำอธิบาย
                    </div>
                    <span class="chip bg-navy-50 text-navy-600">ตาที่ 84 · ดำ</span>
                </div>
                <div class="space-y-4 p-5">
                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div class="rounded-xl bg-red-50 px-3 py-2 ring-1 ring-red-100">
                            <div class="text-lg font-bold text-accent">−6.2</div>
                            <div class="mt-0.5 text-[11px] text-slate-500">แต้มที่เสียไป</div>
                        </div>
                        <div class="rounded-xl bg-navy-50 px-3 py-2 ring-1 ring-navy-100">
                            <div class="text-lg font-bold text-navy-700">R6</div>
                            <div class="mt-0.5 text-[11px] text-slate-500">ตาที่ดีที่สุด</div>
                        </div>
                        <div class="rounded-xl bg-amber-50 px-3 py-2 ring-1 ring-amber-100">
                            <div class="text-lg font-bold text-amber-600">Blunder</div>
                            <div class="mt-0.5 text-[11px] text-slate-500">ระดับความผิดพลาด</div>
                        </div>
                    </div>
                    <p class="rounded-xl bg-navy-50/60 p-4 text-sm leading-relaxed text-slate-700">
                        “การเดิน Q10 ทิ้งหมู่ล่างขวาไว้เหลือสองลมหายใจ ทำให้ขาวได้จังหวะเข้าตัดที่ R6
                        และเขตแดนที่เคยมั่นคงราว 12 แต้มกลายเป็นไม่แน่นอน ผู้เล่นระดับ 5 คิวส่วนใหญ่
                        จะเลือกป้องกันที่ R6 ก่อน”
                    </p>
                    <p class="text-[11px] text-slate-400">
                        คำอธิบายสร้างจากข้อเท็จจริงที่ KataGo คำนวณได้เท่านั้น — พรอมป์ต์ห้ามโมเดลแต่งชื่อตา หมู่หมาก หรือตัวเลขขึ้นมาเอง
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ความสามารถ --}}
    <section class="container-app py-14">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-bold text-navy-800">KataSensei ทำอะไรได้บ้าง</h2>
            <p class="mt-1 text-slate-500">โปรแกรมเดสก์ท็อป (Electron) ที่รวมเอนจิน KataGo และโมเดลภาษาไว้ในตัว</p>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['icon' => 'fa-magnifying-glass-chart', 'title' => 'รีวิวทั้งเกมจากไฟล์ SGF', 'body' => 'เปิดไฟล์ SGF แล้วเดินดูทีละตา พร้อมแต้มที่เสียไปในแต่ละตา ตาที่ดีที่สุด สถานะของหมู่หมากที่เปลี่ยนไป และเขตแดนที่ขยับ'],
                ['icon' => 'fa-comments', 'title' => 'อธิบายเป็นภาษาคน ไทย/อังกฤษ', 'body' => 'ส่งชุดข้อเท็จจริงให้โมเดล Gemma 4 ที่ฝังมาในโปรแกรม เรียบเรียงเป็นคำอธิบาย 2–5 ประโยค ไม่ใช่แค่ตัวเลขวินเรต'],
                ['icon' => 'fa-users-between-lines', 'title' => 'เทียบกับคนระดับเดียวกัน', 'body' => 'ใช้โครงข่ายแบบมนุษย์ (human SL net) ของ KataGo ตอบว่า “คนระดับ 2 คิวเขาเดินตรงไหน” และ “คนที่เก่งกว่า 3 ระดับเดินต่างจากคุณอย่างไร”'],
                ['icon' => 'fa-shield-halved', 'title' => 'อ่านสถานะเป็น–ตายของหมู่หมาก', 'body' => 'จัดสถานะแต่ละหมู่ตั้งแต่ CAPTURED, DEAD, CRITICAL, UNSETTLED ไปจนถึง ALIVE และ PASS_ALIVE พร้อมข้อมูลลมหายใจ บันได และจุดตัด'],
                ['icon' => 'fa-chess-board', 'title' => 'เล่นกับ AI ตามระดับที่เลือก', 'body' => 'ประลองกับโครงข่ายที่เดินเหมือนมนุษย์ในระดับฝีมือที่กำหนดเอง เหมาะกับการซ้อมก่อนลงแข่งจริง'],
                ['icon' => 'fa-lock', 'title' => 'ทำงานในเครื่องทั้งหมด', 'body' => 'KataGo ทำงานเป็นโปรเซสลูก ส่วนโมเดลภาษารันในโปรแกรมโดยตรง ไม่มีข้อมูลเกมใดถูกส่งออกไปยังเซิร์ฟเวอร์ภายนอก'],
            ] as $f)
                <div class="card p-6">
                    <div class="grid h-11 w-11 place-items-center rounded-xl bg-navy-50 text-navy-600 ring-1 ring-navy-100">
                        <i class="fa-solid {{ $f['icon'] }}"></i>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-navy-800">{{ $f['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $f['body'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ระดับความผิดพลาด --}}
    <section class="container-app pb-14">
        <div class="card overflow-hidden">
            <div class="border-b border-navy-100/70 p-6 sm:p-8">
                <h2 class="text-2xl font-bold text-navy-800">วัดความผิดพลาดตามสถานการณ์ ไม่ใช่ตามตารางตายตัว</h2>
                <p class="mt-2 max-w-3xl text-slate-600">
                    เสีย 2 แต้มกลางกระดานตอนกำลังตะลุมบอน กับเสีย 2 แต้มตอนปลายเกมที่รูปหมากนิ่งแล้ว
                    ไม่ใช่ความผิดพลาดขนาดเดียวกัน KataSensei จึงปรับเกณฑ์ตามความไม่แน่นอนของรูปหมากนั้น ๆ
                    และมีข้อยกเว้นกำกับไว้อีกชั้น
                </p>
            </div>
            <div class="grid gap-px bg-navy-100/70 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['name' => 'Inaccuracy', 'th' => 'ไม่แม่นยำ', 'color' => 'text-teal', 'body' => 'พลาดเล็กน้อย ยังพอมีตาที่ดีกว่า'],
                    ['name' => 'Mistake', 'th' => 'ผิดพลาด', 'color' => 'text-gold', 'body' => 'เสียแต้มชัดเจน หรือวินเรตหล่นตั้งแต่ 10% ขึ้นไป'],
                    ['name' => 'Blunder', 'th' => 'พลาดหนัก', 'color' => 'text-coral', 'body' => 'เสียเปรียบมาก หรือวินเรตหล่นตั้งแต่ 25% ขึ้นไป'],
                    ['name' => 'Catastrophe', 'th' => 'หายนะ', 'color' => 'text-accent', 'body' => 'ตาเดียวเปลี่ยนผลของเกม'],
                ] as $s)
                    <div class="bg-white p-6">
                        <div class="text-sm font-bold {{ $s['color'] }}">{{ $s['name'] }}</div>
                        <div class="mt-0.5 text-xs text-slate-400">{{ $s['th'] }}</div>
                        <p class="mt-3 text-sm text-slate-600">{{ $s['body'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="bg-navy-50/60 px-6 py-4 text-sm text-slate-600 sm:px-8">
                <i class="fa-solid fa-circle-info mr-1 text-navy-400"></i>
                ถ้าเกมตัดสินไปแล้ว (วินเรตเกิน 95/5) หรือโปรแกรมยังคำนวณตานั้นได้ไม่ลึกพอ
                ระดับความผิดพลาดจะถูกจำกัดไว้ พร้อมแจ้งเหตุผลกำกับ — คำเตือนที่ถึงมือผู้อ่านมีค่ากว่าตัวเลขที่มั่นใจเกินจริง
            </div>
        </div>
    </section>

    {{-- ดาวน์โหลดและติดตั้ง --}}
    <section id="download" class="container-app pb-14">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-bold text-navy-800">ดาวน์โหลดและติดตั้ง</h2>
            <p class="mt-1 text-slate-500">เวอร์ชัน 1.0.0 สำหรับ Windows 64-bit — ต้องใช้ทั้งสองไฟล์</p>
        </div>

        <div class="mt-6 grid gap-5 lg:grid-cols-2">
            <div class="card flex flex-col p-6">
                <div class="flex items-start gap-3">
                    <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-accent/10 text-accent">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-navy-800">KataSensei-Setup-1.0.0.exe</h3>
                        <p class="mt-1 text-sm text-slate-600">ตัวติดตั้งโปรแกรมหลัก (หน้ารีวิว หน้าเล่นกับ AI และโมเดลภาษา) ขนาดราว 360 MB</p>
                    </div>
                </div>
                <a href="{{ $setupUrl }}" target="_blank" rel="noopener noreferrer" class="btn-accent mt-5 w-full">
                    <i class="fa-solid fa-download"></i> ดาวน์โหลดตัวติดตั้ง
                </a>
            </div>

            <div class="card flex flex-col p-6">
                <div class="flex items-start gap-3">
                    <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-navy-50 text-navy-600 ring-1 ring-navy-100">
                        <i class="fa-solid fa-microchip"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-navy-800">katasensei-engine-v1.0.0.zip</h3>
                        <p class="mt-1 text-sm text-slate-600">เอนจิน KataGo ที่ปรับแต่งให้สร้างรายงานการสอน ขนาดราว 3.3 MB</p>
                    </div>
                </div>
                <a href="{{ $engineUrl }}" target="_blank" rel="noopener noreferrer" class="btn-ghost mt-5 w-full">
                    <i class="fa-solid fa-download"></i> ดาวน์โหลดเอนจิน
                </a>
            </div>
        </div>

        <ol class="mt-8 grid gap-5 sm:grid-cols-3">
            @foreach ([
                ['n' => '1', 'title' => 'แตกไฟล์เอนจิน', 'body' => 'แตก katasensei-engine-v1.0.0.zip เก็บไว้ในโฟลเดอร์ที่จำง่าย ข้างในคือ KataGo ที่ถูกดัดแปลงให้มีฟีเจอร์สอน'],
                ['n' => '2', 'title' => 'ติดตั้งโปรแกรม', 'body' => 'ดับเบิลคลิก KataSensei-Setup-1.0.0.exe แล้วทำตามขั้นตอนบนหน้าจอจนเสร็จ'],
                ['n' => '3', 'title' => 'ตั้งค่าครั้งแรก', 'body' => 'เปิดหน้า Settings ชี้ไปที่ไฟล์เอนจินและไฟล์โมเดลที่แตกไว้ จากนั้นกดดาวน์โหลดโมเดล Gemma จากหน้าเดียวกัน'],
            ] as $step)
                <li class="card p-6">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-navy-600 text-sm font-bold text-white">{{ $step['n'] }}</span>
                    <h3 class="mt-4 font-bold text-navy-800">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $step['body'] }}</p>
                </li>
            @endforeach
        </ol>

        <p class="mt-6 rounded-2xl bg-white p-5 text-sm text-slate-600 shadow-card ring-1 ring-navy-100/70">
            <i class="fa-solid fa-triangle-exclamation mr-1 text-gold"></i>
            หากยังไม่ได้ชี้ path ไปที่เอนจิน โปรแกรมจะขึ้นข้อความให้ระบุตำแหน่ง KataGo ในหน้า Settings ก่อนจึงจะเริ่มวิเคราะห์ได้
            และการเทียบระดับฝีมือกับผู้เล่นคนอื่นต้องใช้ไฟล์โครงข่ายแบบมนุษย์ (<code class="rounded bg-navy-50 px-1 py-0.5 text-xs">b18c384nbt-humanv0</code>) ด้วย
        </p>
    </section>

    {{-- ผู้ใช้ macOS / Linux + สัญญาอนุญาต --}}
    <section class="container-app pb-16">
        <div class="grid gap-5 lg:grid-cols-2">
            <div class="card p-6 sm:p-8">
                <h3 class="text-lg font-bold text-navy-800"><i class="fa-brands fa-apple mr-1"></i> ใช้ macOS หรือ Linux อยู่?</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    เวอร์ชัน 1.0.0 ปล่อยตัวติดตั้งเฉพาะ Windows แต่ซอร์สโค้ดคอมไพล์ได้ทุกแพลตฟอร์ม
                    (รองรับแบ็กเอนด์ OpenCL, CUDA, TensorRT, Eigen และ Metal) ดูขั้นตอนได้ในไฟล์ Compiling.md ของโปรเจกต์
                </p>
                <a href="{{ $repoUrl }}" target="_blank" rel="noopener noreferrer" class="btn-ghost mt-5">
                    <i class="fa-brands fa-github"></i> วิธีคอมไพล์เอง
                </a>
            </div>

            <div class="card p-6 sm:p-8">
                <h3 class="text-lg font-bold text-navy-800"><i class="fa-solid fa-scale-balanced mr-1"></i> สัญญาอนุญาต</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li><i class="fa-solid fa-check mr-2 text-teal"></i> ส่วนของ KataGo อยู่ภายใต้สัญญาอนุญาต MIT</li>
                    <li><i class="fa-solid fa-check mr-2 text-teal"></i> ตัวโปรแกรมเดสก์ท็อป KataSensei อยู่ภายใต้ GPL-3.0</li>
                    <li><i class="fa-solid fa-check mr-2 text-teal"></i> พัฒนาต่อยอดจาก KataGo ของ lightvector</li>
                </ul>
                <p class="mt-4 text-xs text-slate-400">รายละเอียดทั้งหมดอยู่ในไฟล์ LICENSE ของโปรเจกต์</p>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="container-app pb-16">
        <div class="card overflow-hidden">
            <div class="grid items-center gap-6 p-8 sm:grid-cols-[1fr_auto] sm:p-10">
                <div>
                    <h3 class="text-xl font-bold text-navy-800">มีไฟล์ SGF อยู่แล้วใช่ไหม?</h3>
                    <p class="mt-2 text-slate-600">
                        ดาวน์โหลด KataSensei ไปรีวิวเกมของคุณ แล้วกลับมาลงเกมไว้ในคลังเกมของ SiamGoDB ให้คนอื่นได้เรียนรู้ต่อ
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ $releaseUrl }}" target="_blank" rel="noopener noreferrer" class="btn-accent">
                        <i class="fa-solid fa-download"></i> ดาวน์โหลด
                    </a>
                    <a href="{{ route('games.index') }}" class="btn-ghost">เปิดคลังเกม</a>
                </div>
            </div>
        </div>
    </section>
@endsection
