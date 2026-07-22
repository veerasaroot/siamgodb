{{-- Meta tags กลาง: SEO + Open Graph + Twitter Card --}}
@php
    $metaTitle = trim($__env->yieldContent('title', 'SiamGoDB — คลังฐานข้อมูลเกมหมากล้อมของคนไทย'));
    $metaDescription = trim($__env->yieldContent('meta_description',
        'ฐานข้อมูลเกมหมากล้อม (โกะ / Weiqi / Baduk) ของคนไทย — ค้นหา ศึกษา และร่วมลงบันทึกเกม พร้อมตัวแสดงกระดานเดินหมากและไฟล์ SGF'));
    $ogType = trim($__env->yieldContent('og_type', 'website'));
    $ogImage = trim($__env->yieldContent('og_image', ''));
    $ogImage = $ogImage !== '' ? $ogImage : url('/images/og1.png');
    if (! \Illuminate\Support\Str::startsWith($ogImage, ['http://', 'https://'])) {
        $ogImage = url($ogImage);
    }
    $canonical = url()->current();
@endphp

<meta name="description" content="{{ $metaDescription }}">
<meta name="robots" content="index, follow">
<link rel="canonical" href="{{ $canonical }}">
<meta name="theme-color" content="#1a477f">

{{-- Open Graph --}}
<meta property="og:site_name" content="SiamGoDB">
<meta property="og:locale" content="th_TH">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:width" content="2880">
<meta property="og:image:height" content="1364">
<meta property="og:image:alt" content="SiamGoDB — ฐานข้อมูลหมากล้อมเพื่อคนไทย">

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">
