@props([
    'eyebrow',
    'title',
    'description',
    'image' => null,
    'imageAlt' => null,
])

<section class="relative overflow-hidden bg-cream-50">
    <div class="sun-disc pointer-events-none absolute -right-28 -top-28 size-80 rounded-full opacity-70" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-36 bottom-0 size-80 rounded-full bg-skyblue-100/80" aria-hidden="true"></div>
    <div class="dot-pattern pointer-events-none absolute inset-y-0 right-0 hidden w-1/3 opacity-30 [background-image:radial-gradient(circle_at_1px_1px,rgba(14,36,16,0.18)_1px,transparent_0)] lg:block" aria-hidden="true"></div>

    <div class="container-page relative grid gap-12 py-16 sm:py-20 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:py-24">
        <div class="reveal">
            <p class="eyebrow">{{ $eyebrow }}</p>

            <h1 class="mt-5 max-w-3xl font-display text-4xl font-bold leading-[1.05] tracking-tight text-forest-950 text-balance sm:text-5xl lg:text-6xl">
                {{ $title }}
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-8 text-ink-500 text-pretty">
                {{ $description }}
            </p>

            {{ $slot }}
        </div>

        @if ($image)
            <div class="reveal reveal-delay-2 relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="sun-disc absolute -right-4 -top-6 size-36 rounded-full" aria-hidden="true"></div>

                <div class="photo-arch relative overflow-hidden border-[8px] border-white shadow-soft">
                    <img
                        src="{{ asset($image) }}"
                        alt="{{ $imageAlt ?? '' }}"
                        class="aspect-[5/4] w-full object-cover"
                    >
                </div>

                <div class="absolute -bottom-6 -left-4 rounded-3xl bg-forest-950 px-5 py-4 text-white shadow-xl sm:-left-8">
                    <p class="font-display text-[0.65rem] font-semibold uppercase tracking-[0.24em] text-sun-300">JP-Ubuntu</p>
                    <p class="mt-1 text-sm font-medium text-cream-100">Feeding Africa is possible.</p>
                </div>
            </div>
        @endif
    </div>
</section>
