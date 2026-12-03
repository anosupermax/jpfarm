@props([
    'name',
    'class' => 'size-5',
])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
    @switch($name)
        @case('phone')
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
            @break
        @case('mail')
            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
            @break
        @case('pin')
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="8.25" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 1.75" />
            @break
        @case('arrow-right')
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            @break
        @case('arrow-up-right')
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10" />
            @break
        @case('menu')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            @break
        @case('close')
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            @break
        @case('check')
            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            @break
        @case('leaf')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 19.5C5 11.5 10 5.5 20 4.5c-1 10-6.5 15.5-15 15Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 19.5c2.5-5.5 6-9 11-11.5" />
            @break
        @case('community')
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0ZM12 19.5a8.26 8.26 0 0 1-2.376-.352 6.375 6.375 0 0 1 11.964-3.07M12 19.5a6.375 6.375 0 0 0 2.376-11.998M12 19.5a6.375 6.375 0 0 1-3.876-11.684" />
            @break
        @case('sparkle')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3m9-9h-3M6 12H3m14.485-6.485-2.12 2.12m-8.73 8.73-2.12 2.12m12.97 0-2.12-2.12m-8.73-8.73-2.12-2.12" />
            <circle cx="12" cy="12" r="3.25" />
            @break
        @case('shield')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v5.25c0 4.42 3.16 8.12 7.5 9.25 4.34-1.13 7.5-4.83 7.5-9.25V6L12 3Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2.25 2.25L15.75 9.75" />
            @break
        @case('heart')
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
            @break
        @case('sun')
            <circle cx="12" cy="12" r="4.25" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2.25v2.5m0 14.5v2.5m9.75-9.75h-2.5m-14.5 0h-2.5m16.63-6.88-1.77 1.77M6.14 17.86l-1.77 1.77m13.26 0-1.77-1.77M6.14 6.14 4.37 4.37" />
            @break
        @case('market')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.75 4.5 4.5h15L21 9.75M3 9.75h18m-18 0v9.75a.75.75 0 0 0 .75.75h14.25a.75.75 0 0 0 .75-.75V9.75M9 20.25v-5.25h6v5.25" />
            @break
        @case('chevron-left')
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
            @break
        @case('chevron-right')
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5 15.75 12l-7.5 7.5" />
            @break
        @case('quote')
            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 10.5H4.5V7.5A1.5 1.5 0 0 1 6 6h1.5m10.5 4.5h-3V7.5A1.5 1.5 0 0 1 16.5 6H18M4.5 10.5v3A4.5 4.5 0 0 0 9 18h1.5m9-7.5v3a4.5 4.5 0 0 1-4.5 4.5h-1.5" />
            @break
        @case('truck')
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm10.5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5.25h11.25v13.5M14.25 8.25h3l3.75 4.5v6H19.5M3 18.75h2.25M8.25 18.75h8.25" />
            @break
        @case('seedling')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25v-8.25m0 0c0-4.142 2.813-7.5 6.75-7.5v2.25c0 4.142-2.813 7.5-6.75 7.5Zm0 0C12 9.858 9.188 6.5 5.25 6.5v2.25c0 4.142 2.813 7.5 6.75 7.5Z" />
            @break
        @case('eye')
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            @break
    @endswitch
</svg>
