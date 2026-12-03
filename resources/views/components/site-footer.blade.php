@php
    $quickLinks = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About the farm', 'route' => 'about'],
        ['label' => 'Our farms', 'route' => 'farms'],
        ['label' => 'Gallery', 'route' => 'gallery'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];

    $offerings = [
        ['label' => 'Crop production', 'anchor' => 'crops'],
        ['label' => 'Livestock & animal husbandry', 'anchor' => 'livestock'],
        ['label' => 'Agro-processing', 'anchor' => 'processing'],
        ['label' => 'Outgrower programmes', 'anchor' => 'outgrowers'],
        ['label' => 'Farm-to-market supply', 'anchor' => 'supply'],
        ['label' => 'Training & advisory', 'anchor' => 'advisory'],
    ];
@endphp

<footer class="relative overflow-hidden bg-forest-950 text-cream-200">
    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-sun-400 via-forest-500 to-skyblue-500" aria-hidden="true"></div>
    <div class="dot-pattern pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
    <div class="sun-disc pointer-events-none absolute -right-24 -top-24 size-72 rounded-full opacity-15" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-28 bottom-0 size-80 rounded-full border border-white/5" aria-hidden="true"></div>

    <div class="container-page relative py-16 lg:py-20">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3" aria-label="{{ $site['name'] }} home">
                    <img
                        src="{{ asset('assets/images/logo.png') }}"
                        alt="{{ $site['name'] }} logo"
                        class="size-14 object-contain"
                    >
                    <span class="leading-tight">
                        <span class="block font-display text-lg font-bold tracking-tight text-white">JP-UBUNTU</span>
                        <span class="block text-[0.58rem] font-semibold uppercase tracking-[0.3em] text-sun-300">Integrated Farms</span>
                    </span>
                </a>

                <p class="mt-6 max-w-sm text-sm leading-6 text-cream-200/65">
                    An integrated farm growing crops, raising livestock and adding value from our base in Abuja — because we believe feeding Africa is possible.
                </p>

                <p class="mt-5 text-xs font-semibold uppercase tracking-[0.2em] text-sun-300">
                    A division of {{ $site['parent'] }}
                </p>

                <div class="mt-6 flex items-center gap-3">
                    @foreach ($site['socials'] as $social)
                        <a
                            href="{{ $social['href'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex size-10 items-center justify-center rounded-full border border-white/12 text-cream-200/70 transition hover:border-sun-300 hover:text-sun-300"
                            aria-label="Follow {{ $site['name'] }} on {{ $social['label'] }}"
                        >
                            <x-social-icon :name="$social['icon']" class="size-4" />
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2">
                <h2 class="font-display text-xs font-semibold uppercase tracking-[0.24em] text-white">Explore</h2>
                <ul class="mt-5 space-y-3 text-sm">
                    @foreach ($quickLinks as $link)
                        <li>
                            <a href="{{ route($link['route']) }}" class="text-cream-200/65 transition hover:text-sun-300">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="font-display text-xs font-semibold uppercase tracking-[0.24em] text-white">What we grow</h2>
                <ul class="mt-5 space-y-3 text-sm">
                    @foreach ($offerings as $offering)
                        <li>
                            <a href="{{ route('farms') }}#{{ $offering['anchor'] }}" class="text-cream-200/65 transition hover:text-sun-300">
                                {{ $offering['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="font-display text-xs font-semibold uppercase tracking-[0.24em] text-white">Get in touch</h2>
                <ul class="mt-5 space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <x-icon name="pin" class="mt-0.5 size-4 shrink-0 text-sun-400" />
                        <span class="leading-6 text-cream-200/65">{{ $site['address'] }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-icon name="phone" class="mt-0.5 size-4 shrink-0 text-sun-400" />
                        <span class="leading-6">
                            <a href="tel:{{ $site['phone'] }}" class="text-cream-200/65 transition hover:text-sun-300">{{ $site['phone_display'] }}</a>
                            <span class="mt-1 block text-[0.7rem] uppercase tracking-[0.16em] text-cream-200/40">Farm manager · {{ $site['farm_phone_display'] }}</span>
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-icon name="mail" class="mt-0.5 size-4 shrink-0 text-sun-400" />
                        <a href="mailto:{{ $site['email'] }}" class="break-all leading-6 text-cream-200/65 transition hover:text-sun-300">{{ $site['email'] }}</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-icon name="clock" class="mt-0.5 size-4 shrink-0 text-sun-400" />
                        <span class="leading-6 text-cream-200/65">{{ $site['hours'] }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/8 pt-8 text-xs text-cream-200/45 sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ $site['name'] }}. All rights reserved.</p>
            <p class="flex items-center gap-2">
                <span class="size-1.5 rounded-full bg-sun-400"></span>
                Rooted in Ubuntu. Growing for Nigeria.
            </p>
        </div>
    </div>
</footer>
