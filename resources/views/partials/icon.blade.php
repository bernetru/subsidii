@php($size = $size ?? 22)
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="{{ $class ?? '' }}">
    @switch($name)
        @case('home')
            <path d="M4 10.5 12 4l8 6.5V20a1 1 0 0 1-1 1h-4.5v-6h-5v6H5a1 1 0 0 1-1-1v-9.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            @break
        @case('family')
            <circle cx="8.5" cy="7.5" r="2.6" stroke="currentColor" stroke-width="1.5"/>
            <circle cx="16.5" cy="9.5" r="2" stroke="currentColor" stroke-width="1.5"/>
            <path d="M3.8 19c.5-3.1 2.4-5 4.7-5s4.2 1.9 4.7 5M14 19c.3-2.4 1.6-3.9 3.3-3.9 1.5 0 2.6 1.3 2.9 3.4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            @break
        @case('building')
            <path d="M4 20V5.5A1.5 1.5 0 0 1 5.5 4h7A1.5 1.5 0 0 1 14 5.5V20M14 10h4.5A1.5 1.5 0 0 1 20 11.5V20M2.5 20h19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M7 8h4M7 11.5h4M7 15h4M17 13.5h.01M17 17h.01" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
            @break
        @case('shield')
            <path d="M12 3.5 19 6v5.5c0 4.2-2.8 7.3-7 9-4.2-1.7-7-4.8-7-9V6l7-2.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            <path d="m9.2 11.8 2 2 3.6-3.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @case('accessibility')
            <circle cx="12" cy="4.8" r="1.8" stroke="currentColor" stroke-width="1.5"/>
            <path d="M5 9h14M12 9v5M12 14l-3 6M12 14l3 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @case('elder')
            <circle cx="10" cy="6.5" r="2.8" stroke="currentColor" stroke-width="1.5"/>
            <path d="M6.5 20c0-4 1.6-6.5 3.5-6.5S13.5 16 13.5 20M17 8v12M14.5 10.5h5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            @break
        @case('student')
            <path d="M3 9.5 12 5l9 4.5-9 4.5-9-4.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            <path d="M6.5 11.7V16c0 1.5 2.5 2.8 5.5 2.8s5.5-1.3 5.5-2.8v-4.3M20.5 10v5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            @break
        @case('briefcase')
            <rect x="3.5" y="7.5" width="17" height="12" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
            <path d="M9 7.5V5.8c0-.7.6-1.3 1.3-1.3h3.4c.7 0 1.3.6 1.3 1.3v1.7M3.5 12.5h17M10.5 12.5v2h3v-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            @break
        @case('leaf')
            <path d="M19.5 4.5c0 8-4.3 12-9 12-2.5 0-4.5-1.8-4.5-4.2 0-4.6 5.3-7.8 13.5-7.8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            <path d="M4 20c2.5-4.5 5.5-7.5 10-10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            @break
        @case('car')
            <path d="m5 11 1.6-4.4A1.5 1.5 0 0 1 8 5.6h8a1.5 1.5 0 0 1 1.4 1L19 11M4 11h16a1 1 0 0 1 1 1v4.5a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V12a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            <circle cx="7.2" cy="14.8" r="1.3" stroke="currentColor" stroke-width="1.4"/>
            <circle cx="16.8" cy="14.8" r="1.3" stroke="currentColor" stroke-width="1.4"/>
            @break
        @case('doc')
            <path d="M6 3.5h8.2L19 8.3V20a.5.5 0 0 1-.5.5h-12A.5.5 0 0 1 6 20V4a.5.5 0 0 1 .5-.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            <path d="M14 3.8V8.5h4.7M9 12h6M9 15h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @case('calc')
            <rect x="5" y="3.5" width="14" height="17" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
            <path d="M8 7h8v3H8zM8.5 13.5h.01M12 13.5h.01M15.5 13.5h.01M8.5 17h.01M12 17h.01M15.5 17h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            @break
        @case('search')
            <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.6"/>
            <path d="m16 16 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            @break
        @case('wallet')
            <path d="M4 7.5h14.5A1.5 1.5 0 0 1 20 9v8.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 17.5v-10A1.5 1.5 0 0 1 5.5 6H18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M16 12.5h2.5v3H16z" stroke="currentColor" stroke-width="1.5"/>
            @break
        @case('check')
            <path d="m5 12.5 4.2 4.2L19 6.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @case('arrow')
            <path d="M4 12h15M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @case('info')
            <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.5"/>
            <path d="M12 11v5.5M12 7.8v.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            @break
        @case('clock')
            <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.5"/>
            <path d="M12 7v5.3l3.5 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @case('pin')
            <path d="M12 21s6.5-6 6.5-11a6.5 6.5 0 1 0-13 0C5.5 15 12 21 12 21Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            <circle cx="12" cy="10" r="2.3" stroke="currentColor" stroke-width="1.5"/>
            @break
        @case('phone')
            <path d="M6.5 3.8h3l1.2 3.6-1.9 1.4a12 12 0 0 0 5.4 5.4l1.4-1.9 3.6 1.2v3a1.6 1.6 0 0 1-1.8 1.6C10.6 17.6 6.4 13.4 4.9 5.6a1.6 1.6 0 0 1 1.6-1.8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
            @break
        @case('mail')
            <rect x="3" y="5.5" width="18" height="13" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
            <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @default
            <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.5"/>
    @endswitch
</svg>
