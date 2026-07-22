@props(['class' => 'h-8 w-8'])
{{-- โลโก้ SiamGoDB: กระดานหมากล้อมกับหมากดำ-ขาว --}}
<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect x="1.5" y="1.5" width="37" height="37" rx="8" fill="#ffb600"/>
    <g stroke="#1a477f" stroke-width="1.4" opacity="0.55">
        <path d="M11 9V31M20 9V31M29 9V31M9 11H31M9 20H31M9 29H31"/>
    </g>
    <circle cx="11" cy="11" r="4.2" fill="#191e23"/>
    <circle cx="29" cy="29" r="4.2" fill="#ffffff" stroke="#1a477f" stroke-width="1.2"/>
    <circle cx="20" cy="20" r="3" fill="#ea0c42"/>
</svg>
