@php
    $shortLabels = ['Crops', 'Livestock', 'Processing', 'Outgrowers', 'Supply', 'Advisory'];
@endphp

<x-layouts.app title="Our farms & services">
    <x-page-hero
        eyebrow="Our farms & services"
        title="One integrated farm, six ways to grow."
        description="Crops, livestock, processing, outgrower support, supply and advisory work together at JP-Ubuntu. Explore what we do, and find the right place to plug in."
        image="assets/images/cocoa-pods.jpg"
        image-alt="Golden cocoa pods clustered on a tree trunk"
    >
        <div class="mt-8 flex flex-wrap items-center gap-3">
            <a href="{{ route('contact') }}" class="btn btn-primary">
                Talk to the farm
                <x-icon name="arrow-right" class="size-4" />
            </a>
            <a href="#crops" class="btn btn-outline">
                Browse our services
            </a>
        </div>
    </x-page-hero>

    <div class="border-y border-forest-900/8 bg-white">
        <div class="container-page flex gap-2 overflow-x-auto py-4">
            @foreach ($farms as $farm)
                <a
                    href="#{{ $farm['id'] }}"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full border border-forest-900/10 bg-cream-50 px-4 py-2 text-xs font-semibold text-forest-800 transition hover:border-sun-400 hover:bg-sun-50"
                >
                    <span class="text-[0.6rem] text-forest-500">{{ $farm['number'] }}</span>
                    {{ $shortLabels[$loop->index] }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="divide-y divide-forest-900/8 bg-white">
        @foreach ($farms as $farm)
            <section id="{{ $farm['id'] }}" class="scroll-mt-24 py-14 sm:py-16 lg:py-20">
                <div class="container-page">
                    <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
                        <div class="reveal relative {{ $loop->even ? 'lg:order-2' : '' }}">
                            <div class="sun-disc absolute -right-5 -top-6 size-28 rounded-full opacity-80" aria-hidden="true"></div>

                            <div class="relative overflow-hidden rounded-[2rem] bg-forest-100 shadow-card">
                                <img
                                    src="{{ asset($farm['image']) }}"
                                    alt="{{ $farm['image_alt'] }}"
                                    loading="lazy"
                                    class="aspect-[4/3] w-full object-cover"
                                >
                                <span class="absolute left-4 top-4 flex size-12 items-center justify-center rounded-full bg-sun-400 font-display text-sm font-bold text-forest-950 shadow-lg">
                                    {{ $farm['number'] }}
                                </span>
                                <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between gap-3 rounded-2xl bg-white/95 px-4 py-3 shadow-lg backdrop-blur">
                                    <p class="text-[0.6rem] font-semibold uppercase tracking-[0.18em] text-forest-700">{{ $farm['kicker'] }}</p>
                                    <span class="text-[0.6rem] font-semibold uppercase tracking-[0.18em] text-forest-400">JP-Ubuntu</span>
                                </div>
                            </div>
                        </div>

                        <div class="reveal reveal-delay-1">
                            <div class="flex items-center gap-3">
                                <span class="rounded-full bg-forest-50 px-3 py-1 text-[0.6rem] font-semibold uppercase tracking-[0.18em] text-forest-700">
                                    Service {{ $farm['number'] }}
                                </span>
                                <span class="h-px flex-1 bg-forest-900/10"></span>
                            </div>

                            <h2 class="mt-5 font-display text-3xl font-bold tracking-tight text-forest-950 text-balance sm:text-4xl">
                                {{ $farm['title'] }}
                            </h2>

                            <p class="mt-5 text-base leading-7 text-ink-500 text-pretty">{{ $farm['description'] }}</p>

                            <ul class="mt-7 space-y-3">
                                @foreach ($farm['features'] as $feature)
                                    <li class="flex items-start gap-3">
                                        <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-sun-400 text-forest-950">
                                            <x-icon name="check" class="size-3" />
                                        </span>
                                        <span class="text-sm font-medium leading-6 text-ink-600">{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="mt-8 flex flex-wrap items-center gap-4">
                                <a href="{{ route('contact', ['interest' => $farm['contact_interest']]) }}" class="btn btn-primary">
                                    Enquire about this farm
                                    <x-icon name="arrow-right" class="size-4" />
                                </a>
                                <a href="tel:{{ $site['farm_phone'] }}" class="text-sm font-semibold text-forest-800 transition hover:text-forest-600">
                                    {{ $site['farm_phone_display'] }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endforeach
    </div>

    <section class="section-space relative overflow-hidden bg-forest-950 text-white">
        <div class="field-pattern pointer-events-none absolute inset-0 opacity-50" aria-hidden="true"></div>
        <div class="sun-disc pointer-events-none absolute -right-24 top-0 size-80 rounded-full opacity-15" aria-hidden="true"></div>

        <div class="container-page relative">
            <x-section-heading
                eyebrow="How we farm"
                title="Good practice is the quiet ingredient."
                description="Every service on the farm rests on the same standards — for soil, animals, harvests and the people we serve."
                align="center"
                light
            />

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($practices as $practice)
                    <article class="reveal {{ $loop->index > 0 ? 'reveal-delay-'.min($loop->index, 3) : '' }} rounded-3xl border border-white/10 bg-white/5 p-6 backdrop-blur-sm">
                        <span class="flex size-11 items-center justify-center rounded-full bg-sun-400 text-forest-950">
                            <x-icon :name="$practice['icon']" class="size-5" />
                        </span>
                        <h3 class="mt-5 font-display text-lg font-semibold text-white">{{ $practice['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-cream-200/65">{{ $practice['summary'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sun-300 transition hover:text-sun-200">
                    Learn about our standards
                    <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>
        </div>
    </section>

    <x-cta-band
        class="bg-cream-50 pt-16 sm:pt-20"
        eyebrow="Buy, partner or visit"
        heading="Tell us what you need from the farm."
        text="From a bag of maize to a season-long supply contract, we would be glad to talk through volumes, timing and delivery."
        image="assets/images/rice-golden.jpg"
        image-alt="Golden rice ready for harvest"
    />
</x-layouts.app>
