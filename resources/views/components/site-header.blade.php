@php
    $navLinks = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Our Farms', 'route' => 'farms'],
        ['label' => 'Gallery', 'route' => 'gallery'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];
@endphp

<div class="bg-forest-950 text-cream-200">
    <div class="container-page flex items-center justify-between gap-4 py-2 text-[0.7rem] font-medium">
        <div class="flex items-center gap-5">
            <a href="tel:{{ $site['phone'] }}" class="inline-flex items-center gap-1.5 transition hover:text-sun-300">
                <x-icon name="phone" class="size-3.5 text-sun-400" />
                {{ $site['phone_display'] }}
            </a>
            <a href="mailto:{{ $site['email'] }}" class="hidden items-center gap-1.5 transition hover:text-sun-300 sm:inline-flex">
                <x-icon name="mail" class="size-3.5 text-sun-400" />
                {{ $site['email'] }}
            </a>
        </div>

        <div class="flex items-center gap-5">
            <span class="hidden items-center gap-1.5 md:inline-flex">
                <x-icon name="pin" class="size-3.5 text-sun-400" />
                Katampe Diplomatic Extension, Abuja
            </span>
            <span class="hidden items-center gap-1.5 lg:inline-flex">
                <x-icon name="clock" class="size-3.5 text-sun-400" />
                Mon – Sat · 8am – 5pm
            </span>
        </div>
    </div>
</div>

<header class="site-header sticky top-0 z-50 border-b border-forest-900/8 bg-cream-50/95 backdrop-blur" data-site-header>
    <div class="container-page flex h-[4.75rem] items-center justify-between gap-5">
        <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="{{ $site['name'] }} home">
            <span class="relative">
                <img
                    src="{{ asset('assets/images/logo.png') }}"
                    alt="{{ $site['name'] }} logo"
                    class="size-14 object-contain"
                >
                <span class="absolute -right-1 -top-1 size-3 rounded-full bg-sun-400 ring-2 ring-cream-50"></span>
            </span>
            <span class="leading-tight">
                <span class="block font-display text-lg font-bold tracking-tight text-forest-950 sm:text-xl">JP-Ubuntu</span>
                <span class="block text-[0.58rem] font-semibold uppercase tracking-[0.3em] text-forest-600">Integrated Farms</span>
            </span>
        </a>

        <nav class="hidden items-center gap-7 lg:flex" aria-label="Primary navigation">
            @foreach ($navLinks as $link)
                <a
                    href="{{ route($link['route']) }}"
                    @class([
                        'nav-link',
                        'nav-link-active' => request()->routeIs($link['route']),
                    ])
                    @if (request()->routeIs($link['route'])) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ route('contact') }}" class="btn btn-sun hidden px-5 py-2.5 sm:inline-flex">
                <span class="size-2 rounded-full bg-forest-900/70"></span>
                Plan a visit
            </a>

            <button
                type="button"
                class="inline-flex size-11 items-center justify-center rounded-2xl border border-forest-900/10 bg-white text-forest-950 transition hover:border-forest-900/25 lg:hidden"
                data-mobile-nav-toggle
                aria-expanded="false"
                aria-controls="mobile-navigation"
                aria-label="Toggle navigation menu"
            >
                <x-icon name="menu" class="size-5" data-mobile-nav-open-icon />
                <x-icon name="close" class="hidden size-5" data-mobile-nav-close-icon />
            </button>
        </div>
    </div>

    <nav id="mobile-navigation" class="mobile-nav border-t border-forest-900/8 bg-cream-50 lg:hidden" data-mobile-nav aria-label="Mobile navigation">
        <div class="container-page flex flex-col gap-1 py-4">
            @foreach ($navLinks as $link)
                <a
                    href="{{ route($link['route']) }}"
                    @class([
                        'flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-semibold transition',
                        'bg-forest-900 text-white' => request()->routeIs($link['route']),
                        'text-forest-900 hover:bg-forest-50' => ! request()->routeIs($link['route']),
                    ])
                >
                    {{ $link['label'] }}
                    <x-icon name="arrow-up-right" class="size-4 opacity-60" />
                </a>
            @endforeach

            <div class="mt-3 grid gap-1 border-t border-forest-900/8 pt-4">
                <a href="tel:{{ $site['phone'] }}" class="flex items-center gap-2 rounded-xl px-4 py-2 text-sm text-ink-500">
                    <x-icon name="phone" class="size-4 text-forest-500" />
                    {{ $site['phone_display'] }}
                </a>
                <a href="mailto:{{ $site['email'] }}" class="flex items-center gap-2 break-all rounded-xl px-4 py-2 text-sm text-ink-500">
                    <x-icon name="mail" class="size-4 shrink-0 text-forest-500" />
                    {{ $site['email'] }}
                </a>
            </div>

            <a href="{{ route('contact') }}" class="btn btn-primary mt-3">
                Plan a farm visit
                <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>
    </nav>
</header>
