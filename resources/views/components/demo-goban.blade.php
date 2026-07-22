{{-- ภาพกระดานตัวอย่างสำหรับหน้าแรก (9x9 มุมหนึ่ง) --}}
<svg viewBox="0 0 300 300" class="h-full w-full" xmlns="http://www.w3.org/2000/svg">
    <g stroke="#5b3a12" stroke-width="1.4" opacity="0.7">
        @for ($i = 0; $i < 9; $i++)
            <line x1="{{ 12 + $i * 34 }}" y1="12" x2="{{ 12 + $i * 34 }}" y2="284"/>
            <line x1="12" y1="{{ 12 + $i * 34 }}" x2="284" y2="{{ 12 + $i * 34 }}"/>
        @endfor
    </g>
    {{-- จุดดาว --}}
    <g fill="#5b3a12">
        <circle cx="80" cy="80" r="3"/><circle cx="216" cy="80" r="3"/>
        <circle cx="80" cy="216" r="3"/><circle cx="216" cy="216" r="3"/>
        <circle cx="148" cy="148" r="3"/>
    </g>
    {{-- หมาก --}}
    @php $stones = [
        ['x'=>80,'y'=>80,'c'=>'b'],['x'=>114,'y'=>80,'c'=>'w'],['x'=>80,'y'=>114,'c'=>'w'],
        ['x'=>114,'y'=>114,'c'=>'b'],['x'=>148,'y'=>114,'c'=>'b'],['x'=>216,'y'=>216,'c'=>'w'],
        ['x'=>216,'y'=>182,'c'=>'b'],['x'=>182,'y'=>216,'c'=>'b'],['x'=>80,'y'=>216,'c'=>'w'],
        ['x'=>114,'y'=>216,'c'=>'w'],['x'=>114,'y'=>182,'c'=>'b'],
    ]; @endphp
    @foreach ($stones as $s)
        @if ($s['c'] === 'b')
            <circle cx="{{ $s['x'] }}" cy="{{ $s['y'] }}" r="15" fill="#191e23"/>
        @else
            <circle cx="{{ $s['x'] }}" cy="{{ $s['y'] }}" r="15" fill="#fdfdfd" stroke="#b9926a" stroke-width="1"/>
        @endif
    @endforeach
</svg>
