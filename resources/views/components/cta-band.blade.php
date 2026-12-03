@props([
    'eyebrow' => 'Come and see',
    'heading' => 'Taste the difference of food grown with care.',
    'text' => 'Book a farm visit, ask about supply, or explore how we can grow together. Our team is always glad to talk.',
    'image' => 'assets/images/cocoa-harvest.jpg',
    'imageAlt' => 'Farmers sorting freshly harvested cocoa pods',
])

<section {{ $attributes->class('pb-20 sm:pb-24') }}>
    <div class="container-page">
        <div class="relative overflow-hidden rounded-[2.5rem] bg-forest-950 text-white shadow-soft">
            <div class="field-pattern pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
            <div class="sun-disc pointer-events-none absolute -right-16 -top-20 size-64 rounded-full opacity-20" aria-hidden="true"></div>

            <div class="relative grid lg:grid-cols-2">
                <div class="p-8 sm:p-12 lg:p-16">
                    <p class="eyebrow-light">{{ $eyebrow }}</p>
                    <h2 class="mt-5 max-w-lg font-display text-3xl font-bold leading-tight text-white text-balance sm:text-4xl">
                        {{ $heading }}
                    </h2>
                    <p class="mt-5 max-w-md text-base leading-7 text-cream-200/70">
                        {{ $text }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('contact') }}" class="btn btn-sun">
                            Plan a visit
                            <x-icon name="arrow-right" class="size-4" />
                        </a>
                        <a href="tel:{{ $site['farm_phone'] }}" class="btn btn-ghost-light">
                            <x-icon name="phone" class="size-4" />
                            Call the farm
                        </a>
                    </div>
                </div>

                <div class="relative min-h-64 lg:min-h-full">
                    <img
                        src="{{ asset($image) }}"
                        alt="{{ $imageAlt }}"
                        loading="lazy"
                        class="absolute inset-0 size-full object-cover"
                    >
                    <div class="absolute inset-0 bg-gradient-to-r from-forest-950 via-forest-950/20 to-transparent lg:bg-gradient-to-r"></div>

                    <div class="absolute bottom-5 right-5 rounded-2xl bg-white/95 px-4 py-3 text-forest-950 shadow-xl backdrop-blur">
                        <p class="text-[0.6rem] font-semibold uppercase tracking-[0.2em] text-forest-600">Rooted in</p>
                        <p class="font-display text-base font-bold">Ubuntu</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
