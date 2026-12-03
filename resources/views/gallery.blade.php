@php
    $categoryLabels = ['crops' => 'Crops', 'livestock' => 'Livestock', 'people' => 'People'];
@endphp

<x-layouts.app title="Gallery">
    <x-page-hero
        eyebrow="The gallery"
        title="A farm is best understood by looking closely."
        description="Step into our fields and pens: staked yam vines, golden cocoa pods, rice paddies, grazing herds and the people who make the harvest happen."
        image="assets/images/cocoa-harvest.jpg"
        image-alt="Farmers sorting freshly harvested cocoa pods"
    >
        <div class="mt-8 flex flex-wrap gap-2">
            @foreach ($categories as $key => $label)
                <span class="rounded-full border border-forest-900/10 bg-white px-4 py-2 text-xs font-semibold text-forest-700">
                    {{ $label }}
                </span>
            @endforeach
        </div>
    </x-page-hero>

    <section class="section-space bg-white">
        <div class="container-page" data-gallery-root>
            <div class="flex flex-col gap-5 border-b border-forest-900/8 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter gallery by category">
                    @foreach ($categories as $key => $label)
                        <button
                            type="button"
                            class="filter-chip {{ $loop->first ? 'is-active' : '' }}"
                            data-gallery-filter="{{ $key }}"
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <p class="text-sm text-ink-500">
                    <span class="font-display text-lg font-bold text-forest-950" data-gallery-count>{{ count($photos) }}</span>
                    photographs
                </p>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($photos as $photo)
                    <button
                        type="button"
                        class="gallery-entry group relative overflow-hidden rounded-[1.5rem] bg-forest-100 text-left shadow-card outline-none ring-forest-900/30 transition focus-visible:ring-4"
                        data-gallery-item
                        data-category="{{ $photo['category'] }}"
                        data-src="{{ asset($photo['src']) }}"
                        data-alt="{{ $photo['alt'] }}"
                        data-caption="{{ $photo['title'] }} — JP-Ubuntu Integrated Farms"
                        aria-label="View photograph: {{ $photo['title'] }}"
                    >
                        <img
                            src="{{ asset($photo['src']) }}"
                            alt="{{ $photo['alt'] }}"
                            loading="lazy"
                            class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.04]"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/75 via-forest-950/5 to-transparent opacity-80 transition group-hover:opacity-95" aria-hidden="true"></div>

                        <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-5">
                            <div>
                                <p class="text-[0.6rem] font-semibold uppercase tracking-[0.2em] text-sun-300">{{ $categoryLabels[$photo['category']] }}</p>
                                <p class="mt-1 font-display text-base font-semibold text-white">{{ $photo['title'] }}</p>
                            </div>
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-white/15 text-white backdrop-blur transition group-hover:bg-sun-400 group-hover:text-forest-950">
                                <x-icon name="arrow-up-right" class="size-4" />
                            </span>
                        </div>
                    </button>
                @endforeach
            </div>

            <p class="mt-8 flex items-center justify-center gap-2 text-center text-xs text-ink-400">
                <x-icon name="sparkle" class="size-3.5" />
                All photographs were taken on JP-Ubuntu farms and partner fields.
            </p>
        </div>
    </section>

    <x-cta-band
        class="bg-cream-50 pt-16 sm:pt-20"
        eyebrow="See it for yourself"
        heading="Photos are good. A farm visit is better."
        text="Join us for a walk through the fields and livestock units, meet the team, and see how your food is grown first-hand."
        image="assets/images/hero-yam-farm.jpg"
        image-alt="Farmers walking between rows of staked yam vines"
    />

    <div class="lightbox" data-lightbox role="dialog" aria-modal="true" aria-hidden="true" aria-label="Photo viewer">
        <div class="flex h-full w-full max-w-6xl flex-col">
            <div class="flex items-center justify-between gap-4 pt-2">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-white/60">
                    <span data-lightbox-index>1</span> / <span data-lightbox-total>{{ count($photos) }}</span>
                </p>
                <button type="button" class="lightbox-button" data-lightbox-close aria-label="Close photo viewer">
                    <x-icon name="close" class="size-5" />
                </button>
            </div>

            <div class="relative flex flex-1 items-center justify-center gap-2 py-4 sm:gap-6">
                <button type="button" class="lightbox-button absolute left-0 z-10 sm:static" data-lightbox-prev aria-label="Previous photograph">
                    <x-icon name="chevron-left" class="size-5" />
                </button>

                <figure class="flex min-w-0 flex-col items-center">
                    <img class="lightbox-image" data-lightbox-image alt="">
                    <figcaption class="mt-4 max-w-xl text-center text-sm leading-6 text-cream-200/80" data-lightbox-caption></figcaption>
                </figure>

                <button type="button" class="lightbox-button absolute right-0 z-10 sm:static" data-lightbox-next aria-label="Next photograph">
                    <x-icon name="chevron-right" class="size-5" />
                </button>
            </div>

            <p class="pb-2 text-center text-[0.65rem] uppercase tracking-[0.2em] text-white/35">
                Use arrow keys to browse &middot; Esc to close
            </p>
        </div>
    </div>
</x-layouts.app>
