@php
    $statIcons = ['seedling', 'heart', 'sun', 'community'];
    $marqueeWords = ['Yam', 'Cocoa', 'Cassava', 'Maize', 'Rice', 'Goats', 'Sheep', 'Pigs', 'Horticulture', 'Outgrowers'];
    $heroSlides = [
        ['src' => 'assets/images/hero-yam-farm.jpg', 'alt' => 'Farmers walking between rows of staked yam vines'],
        ['src' => 'assets/images/cocoa-harvest.jpg', 'alt' => 'Farmers sorting freshly harvested cocoa pods'],
        ['src' => 'assets/images/goat-herd.jpg', 'alt' => 'A large herd of brown and white goats'],
        ['src' => 'assets/images/rice-paddy.jpg', 'alt' => 'Young rice seedlings in paddy rows'],
    ];
    $gallerySlides = [
        ['src' => 'assets/images/hero-yam-farm.jpg', 'alt' => 'Farmers walking between rows of staked yam vines', 'title' => 'In the yam fields', 'category' => 'From the farm'],
        ['src' => 'assets/images/cocoa-pods-close.jpg', 'alt' => 'Golden cocoa pods clustered on a tree trunk', 'title' => 'Cocoa in season', 'category' => 'Crops'],
        ['src' => 'assets/images/dairy-goats.jpg', 'alt' => 'Dairy goats in a modern housing unit', 'title' => 'Dairy unit', 'category' => 'Livestock'],
        ['src' => 'assets/images/rice-golden.jpg', 'alt' => 'Golden rice ready for harvest', 'title' => 'Golden harvest', 'category' => 'Harvest'],
    ];
@endphp

<x-layouts.app title="Home">
    <section class="relative bg-forest-950" data-hero-carousel aria-roledescription="carousel" aria-label="Highlights from our farms">
        <div class="relative h-[20rem] overflow-hidden sm:h-[27rem] lg:h-[34rem]">
            <div class="flex h-full transition-transform duration-700 ease-[cubic-bezier(0.22,0.61,0.36,1)]" data-hero-carousel-track>
                @foreach ($gallerySlides as $index => $slide)
                    <div class="relative h-full w-full shrink-0" data-hero-carousel-slide role="group" aria-roledescription="slide" aria-label="Image {{ $index + 1 }} of {{ count($gallerySlides) }}">
                        <img
                            src="{{ asset($slide['src']) }}"
                            alt="{{ $slide['alt'] }}"
                            class="h-full w-full object-cover"
                            @if ($loop->first) fetchpriority="high" @endif
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/85 via-forest-950/25 to-transparent" aria-hidden="true"></div>
                        <div class="absolute inset-x-0 bottom-0">
                            <div class="container-page pb-14 sm:pb-16">
                                <p class="eyebrow-light">{{ $slide['category'] }}</p>
                                <p class="mt-3 max-w-2xl font-display text-2xl font-bold leading-tight text-white text-balance sm:text-3xl lg:text-4xl">
                                    {{ $slide['title'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" data-hero-carousel-prev aria-label="Previous gallery image" class="absolute left-3 top-1/2 z-10 flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-forest-900 shadow-md backdrop-blur transition hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sun-400 sm:left-6 sm:size-11">
                <x-icon name="arrow-right" class="size-4 rotate-180" />
            </button>

            <button type="button" data-hero-carousel-next aria-label="Next gallery image" class="absolute right-3 top-1/2 z-10 flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-forest-900 shadow-md backdrop-blur transition hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sun-400 sm:right-6 sm:size-11">
                <x-icon name="arrow-right" class="size-4" />
            </button>

            <div class="absolute bottom-6 left-1/2 z-10 flex -translate-x-1/2 items-center gap-1.5">
                @foreach ($gallerySlides as $index => $slide)
                    <button
                        type="button"
                        data-hero-carousel-dot="{{ $index }}"
                        aria-label="Show image {{ $index + 1 }}: {{ $slide['title'] }}"
                        @if ($loop->first) aria-current="true" @endif
                        @class(['hero-carousel-dot', 'is-active' => $loop->first])
                    ></button>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-cream-50">
        <div class="sun-disc pointer-events-none absolute -right-28 -top-28 size-[26rem] rounded-full opacity-80 sm:size-[34rem]" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-40 top-1/3 size-[22rem] rounded-full border-[3rem] border-skyblue-100/70" aria-hidden="true"></div>
        <div class="dot-pattern pointer-events-none absolute inset-y-0 left-0 w-1/4 opacity-20 [background-image:radial-gradient(circle_at_1px_1px,rgba(14,36,16,0.2)_1px,transparent_0)]" aria-hidden="true"></div>

        <div class="container-page relative">
            <div class="grid items-center gap-14 pb-12 pt-12 sm:pt-16 lg:grid-cols-[1.03fr_0.97fr] lg:gap-10 lg:pb-20 lg:pt-20">
                <div class="reveal">
                    <span class="badge-pill">
                        <span class="size-2 rounded-full bg-sun-500"></span>
                        A division of {{ $site['parent'] }}
                    </span>

                    <h1 class="mt-6 font-display text-[2.8rem] font-bold leading-[1.02] tracking-tight text-forest-950 text-balance sm:text-6xl lg:text-[4.4rem]">
                        Feeding Africa is
                        <span class="relative inline-block text-forest-600">
                            possible.
                            <svg class="absolute -bottom-1 left-0 h-3 w-full text-sun-400" viewBox="0 0 220 14" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M3 10.5C48 4.5 121 2.5 217 7" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-8 text-ink-500 text-pretty">
                        JP-Ubuntu Integrated Farms grows cocoa, cassava, yam, maize, rice and horticulture, and raises goats, sheep and pigs — with the spirit of Ubuntu guiding every harvest.
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-3">
                        <a href="{{ route('farms') }}" class="btn btn-primary">
                            Explore our farms
                            <x-icon name="arrow-right" class="size-4" />
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline">
                            <x-icon name="pin" class="size-4" />
                            Plan a visit
                        </a>
                    </div>

                    <div class="mt-10 flex items-center gap-4">
                        <div class="flex -space-x-3">
                            @foreach (array_slice($team, 0, 3) as $member)
                                <img
                                    src="{{ asset($member['photo']) }}"
                                    alt="{{ $member['name'] }}"
                                    loading="lazy"
                                    class="size-10 rounded-full border-2 border-cream-50 object-cover object-top"
                                >
                            @endforeach
                            <span class="flex size-10 items-center justify-center rounded-full border-2 border-cream-50 bg-forest-900 text-[0.6rem] font-bold text-sun-300">
                                +1
                            </span>
                        </div>
                        <p class="text-xs leading-5 text-ink-500">
                            <span class="font-semibold text-forest-900">A team rooted in Ubuntu.</span><br>
                            Farmers, scientists and neighbours, growing together.
                        </p>
                    </div>
                </div>

                <div class="reveal reveal-delay-2 relative mx-auto w-full max-w-[27rem] lg:max-w-[32rem]">
                    <div class="sun-disc absolute -right-4 top-2 size-40 rounded-full opacity-95 sm:size-52" aria-hidden="true"></div>
                    <div class="absolute -left-5 bottom-14 size-24 rounded-full border-[12px] border-skyblue-200/70" aria-hidden="true"></div>

                    <div class="photo-arch relative ml-6 overflow-hidden border-[10px] border-white shadow-soft lg:ml-10" data-hero-carousel aria-roledescription="carousel" aria-label="Scenes from our farms">
                        <div class="flex transition-transform duration-700 ease-[cubic-bezier(0.22,0.61,0.36,1)]" data-hero-carousel-track>
                            @foreach ($heroSlides as $index => $slide)
                                <div class="w-full shrink-0" data-hero-carousel-slide role="group" aria-roledescription="slide" aria-label="Image {{ $index + 1 }} of {{ count($heroSlides) }}">
                                    <img
                                        src="{{ asset($slide['src']) }}"
                                        alt="{{ $slide['alt'] }}"
                                        class="aspect-[4/5] w-full object-cover object-center"
                                        @if ($loop->first) fetchpriority="high" @endif
                                    >
                                </div>
                            @endforeach
                        </div>

                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-forest-950/45 via-forest-950/5 to-transparent" aria-hidden="true"></div>

                        <div class="absolute bottom-5 left-5 z-10 flex items-center gap-3">
                            <button type="button" data-hero-carousel-prev aria-label="Previous image" class="flex size-9 items-center justify-center rounded-full bg-white/85 text-forest-900 shadow-md backdrop-blur transition hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sun-400">
                                <x-icon name="arrow-right" class="size-3.5 rotate-180" />
                            </button>

                            <div class="flex items-center gap-1.5">
                                @foreach ($heroSlides as $index => $slide)
                                    <button
                                        type="button"
                                        data-hero-carousel-dot="{{ $index }}"
                                        aria-label="Show image {{ $index + 1 }}: {{ $slide['alt'] }}"
                                        @if ($loop->first) aria-current="true" @endif
                                        @class(['hero-carousel-dot', 'is-active' => $loop->first])
                                    ></button>
                                @endforeach
                            </div>

                            <button type="button" data-hero-carousel-next aria-label="Next image" class="flex size-9 items-center justify-center rounded-full bg-white/85 text-forest-900 shadow-md backdrop-blur transition hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sun-400">
                                <x-icon name="arrow-right" class="size-3.5" />
                            </button>
                        </div>
                    </div>

                    <div class="animate-float absolute -left-2 top-8 flex items-center gap-3 rounded-2xl bg-white/95 p-3 pr-5 shadow-xl backdrop-blur">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="" class="size-11 object-contain">
                        <div>
                            <p class="text-[0.55rem] font-semibold uppercase tracking-[0.2em] text-forest-600">Rooted in</p>
                            <p class="font-display text-sm font-bold text-forest-950">Ubuntu spirit</p>
                        </div>
                    </div>

                    <div class="animate-float-slow absolute -bottom-4 right-0 rounded-2xl bg-forest-950 p-4 text-white shadow-xl">
                        <p class="text-[0.55rem] font-semibold uppercase tracking-[0.2em] text-sun-300">Fresh from our fields</p>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach (['Yam', 'Maize', 'Rice', 'Cocoa'] as $crop)
                                <span class="rounded-full bg-white/10 px-2.5 py-1 text-[0.65rem] font-medium text-cream-100">{{ $crop }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="absolute -left-1 bottom-32 hidden size-24 rotate-[-8deg] flex-col items-center justify-center rounded-full bg-sun-400 text-center text-forest-950 shadow-xl ring-4 ring-cream-50 sm:flex sm:size-28">
                        <span class="font-display text-xl font-bold leading-none">100%</span>
                        <span class="mt-1 px-4 text-[0.5rem] font-semibold uppercase leading-3 tracking-[0.18em]">Nigerian grown</span>
                    </div>
                </div>
            </div>

            <div class="reveal relative pb-12 sm:pb-16">
                <div class="grid gap-px overflow-hidden rounded-[1.75rem] border border-forest-900/8 bg-forest-900/8 shadow-card sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($stats as $index => $stat)
                        <div class="flex items-start gap-4 bg-white p-5 sm:p-6">
                            <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-sun-100 text-forest-800">
                                <x-icon :name="$statIcons[$index]" class="size-5" />
                            </span>
                            <div>
                                <p class="stat-number font-display text-2xl font-bold text-forest-950">
                                    <span data-counter="{{ $stat['value'] }}" data-suffix="{{ $stat['suffix'] }}">{{ $stat['value'] }}{{ $stat['suffix'] }}</span>
                                </p>
                                <p class="mt-1 text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-forest-700">{{ $stat['label'] }}</p>
                                <p class="mt-1 text-xs leading-5 text-ink-500">{{ $stat['detail'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="relative overflow-hidden bg-sun-400 py-3.5 text-forest-950">
        <div class="animate-marquee flex w-max items-center">
            @for ($repeat = 0; $repeat < 2; $repeat++)
                <div class="flex shrink-0 items-center gap-8 pr-8">
                    @foreach ($marqueeWords as $word)
                        <span class="flex items-center gap-8 text-sm font-semibold uppercase tracking-[0.2em]">
                            {{ $word }}
                            <span class="size-1.5 rounded-full bg-forest-950/40"></span>
                        </span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <section class="section-space relative overflow-hidden bg-white">
        <div class="pointer-events-none absolute -right-24 top-16 size-72 rounded-full bg-cream-100" aria-hidden="true"></div>

        <div class="container-page relative grid items-center gap-16 lg:grid-cols-2">
            <div class="reveal relative order-2 mx-auto w-full max-w-lg lg:order-1 lg:max-w-none">
                <div class="sun-disc absolute -left-6 -top-6 size-32 rounded-full opacity-90" aria-hidden="true"></div>

                <div class="photo-arch relative overflow-hidden border-[8px] border-white shadow-soft">
                    <img
                        src="{{ asset('assets/images/cocoa-pods.jpg') }}"
                        alt="Ripe cocoa pods growing on a cocoa tree"
                        loading="lazy"
                        class="aspect-[4/3] w-full object-cover"
                    >
                </div>

                <div class="absolute -bottom-8 right-0 w-44 overflow-hidden rounded-3xl border-[7px] border-white shadow-xl sm:-right-4 sm:w-52">
                    <img
                        src="{{ asset('assets/images/goats.jpg') }}"
                        alt="A small herd of goats on pasture"
                        loading="lazy"
                        class="aspect-square w-full object-cover"
                    >
                </div>

                <div class="absolute -left-4 bottom-10 flex size-28 rotate-[-7deg] flex-col items-center justify-center rounded-full bg-forest-950 text-center text-white shadow-xl ring-4 ring-white">
                    <span class="font-display text-sm font-bold uppercase tracking-[0.14em] text-sun-300">Since</span>
                    <span class="mt-1 px-4 text-[0.55rem] font-semibold uppercase leading-3 tracking-[0.16em] text-cream-100">Day one, Ubuntu</span>
                </div>
            </div>

            <div class="reveal reveal-delay-1 order-1 lg:order-2">
                <p class="eyebrow">Who we are</p>
                <h2 class="mt-5 font-display text-3xl font-bold tracking-tight text-forest-950 text-balance sm:text-4xl lg:text-[2.65rem]">
                    An integrated farm built on the spirit of Ubuntu.
                </h2>

                <div class="prose-farm mt-6">
                    <p>
                        JP-Ubuntu Integrated Farms Ltd is the agriculture division of JP Hexagon Services Ltd. From Abuja, we cultivate, raise, process and supply food across Nigeria — combining modern agronomy with the belief that we thrive together.
                    </p>
                    <p>
                        We work with outgrowers, young farmers and local communities, turning good soil and honest effort into dependable food for homes, markets, hotels and processors.
                    </p>
                </div>

                <ul class="mt-8 space-y-4">
                    @foreach ([
                        'Crops, livestock and value addition in one integrated farm',
                        'Outgrower programmes that share value with local farmers',
                        'Careful post-harvest handling that protects every harvest',
                    ] as $point)
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-sun-400 text-forest-950">
                                <x-icon name="check" class="size-3.5" />
                            </span>
                            <span class="text-sm font-medium leading-6 text-ink-600">{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-9 flex flex-wrap items-center gap-5">
                    <a href="{{ route('about') }}" class="btn btn-primary">
                        Our story
                        <x-icon name="arrow-right" class="size-4" />
                    </a>
                    <a href="{{ route('about') }}#team" class="text-sm font-semibold text-forest-800 underline decoration-sun-400 decoration-2 underline-offset-4 transition hover:text-forest-600">
                        Meet the team
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space relative overflow-hidden bg-cream-100">
        <div class="pointer-events-none absolute -left-24 bottom-0 size-72 rounded-full bg-white/60" aria-hidden="true"></div>

        <div class="container-page relative">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <x-section-heading
                    eyebrow="What we do"
                    title="From the soil to the shelf, we grow the whole chain."
                    description="Crops, livestock, processing and community programmes work together so that nothing good goes to waste."
                />

                <a href="{{ route('farms') }}" class="group inline-flex items-center gap-2 text-sm font-semibold text-forest-800 transition hover:text-forest-600">
                    View all farms
                    <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" />
                </a>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($farms as $farm)
                    <div class="reveal {{ $loop->index === 1 ? 'reveal-delay-1' : ($loop->index === 2 ? 'reveal-delay-2' : ($loop->index === 3 ? 'reveal-delay-3' : '')) }}">
                        <x-farm-card :farm="$farm" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-forest-950 py-20 text-white sm:py-24 lg:py-28">
        <div class="field-pattern pointer-events-none absolute inset-0 opacity-50" aria-hidden="true"></div>
        <div class="sun-disc pointer-events-none absolute -right-24 bottom-0 size-80 rounded-full opacity-15" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-30 top-10 size-72 rounded-full border border-white/10" aria-hidden="true"></div>

        <div class="container-page relative grid gap-14 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
            <div class="reveal">
                <p class="eyebrow-light">The Ubuntu promise</p>

                <div class="mt-6 flex items-start gap-4">
                    <span class="mt-1 hidden size-14 shrink-0 items-center justify-center rounded-full bg-sun-400 text-forest-950 sm:flex">
                        <x-icon name="quote" class="size-6" />
                    </span>
                    <blockquote>
                        <p class="font-display text-3xl font-semibold leading-tight text-white text-balance sm:text-4xl">
                            “I am because we are. Feeding Africa is possible.”
                        </p>
                        <footer class="mt-6 flex items-center gap-4">
                            <img
                                src="{{ asset($team[2]['photo']) }}"
                                alt="{{ $team[2]['name'] }}"
                                loading="lazy"
                                class="size-12 rounded-full border-2 border-sun-300/50 object-cover object-top"
                            >
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $team[2]['name'] }}</p>
                                <p class="text-xs uppercase tracking-[0.16em] text-sun-300">{{ $team[2]['role'] }}</p>
                            </div>
                        </footer>
                    </blockquote>
                </div>

                <p class="mt-8 max-w-xl text-base leading-7 text-cream-200/65">
                    Ubuntu reminds us that a farm is never just land and labour. It is neighbours, families and future generations — and every decision we make is measured against what we leave behind.
                </p>
            </div>

            <div class="reveal reveal-delay-2 grid gap-4 sm:grid-cols-2">
                @foreach ($values as $value)
                    <div class="rounded-3xl border border-white/8 bg-white/5 p-6 backdrop-blur-sm">
                        <span class="flex size-11 items-center justify-center rounded-full bg-sun-400 text-forest-950">
                            <x-icon :name="$value['icon']" class="size-5" />
                        </span>
                        <h3 class="mt-5 font-display text-lg font-semibold text-white">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-cream-200/65">{{ $value['summary'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-space relative overflow-hidden bg-white">
        <div class="container-page relative">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <x-section-heading
                    eyebrow="From the gallery"
                    title="Real fields. Real people. Real harvests."
                    description="A glimpse of the crops we tend, the animals we raise and the communities we grow with."
                />

                <a href="{{ route('gallery') }}" class="group inline-flex items-center gap-2 text-sm font-semibold text-forest-800 transition hover:text-forest-600">
                    Open the gallery
                    <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" />
                </a>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:grid-rows-[13rem_13rem]">
                @foreach (array_slice($galleryHighlights, 0, 5) as $photo)
                    <a
                        href="{{ route('gallery') }}"
                        class="group relative overflow-hidden rounded-[1.5rem] bg-forest-100 {{ $loop->first ? 'sm:col-span-2 lg:col-span-2 lg:row-span-2' : '' }}"
                    >
                        <img
                            src="{{ asset($photo['src']) }}"
                            alt="{{ $photo['alt'] }}"
                            loading="lazy"
                            class="size-full min-h-52 object-cover transition duration-500 group-hover:scale-[1.04]"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/70 via-forest-950/10 to-transparent opacity-80 transition group-hover:opacity-95" aria-hidden="true"></div>
                        <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-5">
                            <div>
                                <p class="text-[0.6rem] font-semibold uppercase tracking-[0.2em] text-sun-300">{{ ucfirst($photo['category']) }}</p>
                                <p class="mt-1 font-display text-base font-semibold text-white">{{ $photo['title'] }}</p>
                            </div>
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-white/15 text-white backdrop-blur transition group-hover:bg-sun-400 group-hover:text-forest-950">
                                <x-icon name="arrow-up-right" class="size-4" />
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-space relative overflow-hidden bg-cream-50">
        <div class="pointer-events-none absolute -right-20 top-10 size-72 rounded-full border-[3rem] border-white/70" aria-hidden="true"></div>

        <div class="container-page relative">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <x-section-heading
                    eyebrow="Our people"
                    title="The hands and minds behind the harvest."
                    description="A small leadership team with a shared conviction: good food, grown honestly, can change a continent."
                />

                <a href="{{ route('about') }}#team" class="group inline-flex items-center gap-2 text-sm font-semibold text-forest-800 transition hover:text-forest-600">
                    Meet everyone
                    <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" />
                </a>
            </div>

            <div class="mt-12 grid grid-cols-2 gap-5 lg:grid-cols-4">
                @foreach ($team as $member)
                    <div class="reveal {{ $loop->index > 0 ? 'reveal-delay-'.min($loop->index, 3) : '' }}">
                        <x-team-card :member="$member" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band
        eyebrow="Come and see"
        heading="Where your food grows is worth a visit."
        text="Walk the fields, meet the team and see how crops and livestock are raised at JP-Ubuntu. We welcome buyers, partners, students and neighbours."
        image="assets/images/cocoa-harvest.jpg"
        image-alt="Farmers sorting freshly harvested cocoa pods"
    />

    <x-team-member-modal />
</x-layouts.app>
