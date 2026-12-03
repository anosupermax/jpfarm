@props([
    'farm',
])

<article class="card-hover group flex h-full flex-col overflow-hidden rounded-[1.75rem] border border-forest-900/8 bg-white shadow-card">
    <div class="relative overflow-hidden">
        <img
            src="{{ asset($farm['image']) }}"
            alt="{{ $farm['image_alt'] }}"
            loading="lazy"
            class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.04]"
        >
        <span class="absolute left-4 top-4 flex size-11 items-center justify-center rounded-full bg-sun-400 font-display text-sm font-bold text-forest-950 shadow-lg shadow-forest-950/15">
            {{ $farm['number'] }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-6">
        <p class="text-[0.65rem] font-semibold uppercase tracking-[0.22em] text-forest-600">{{ $farm['kicker'] }}</p>
        <h3 class="mt-2 font-display text-xl font-semibold leading-tight text-forest-950">{{ $farm['title'] }}</h3>
        <p class="mt-3 flex-1 text-sm leading-6 text-ink-500">{{ $farm['summary'] }}</p>

        <a
            href="{{ route('farms') }}#{{ $farm['id'] }}"
            class="group/link mt-6 inline-flex items-center gap-2 text-sm font-semibold text-forest-800 transition hover:text-forest-600"
        >
            Explore this farm
            <x-icon name="arrow-right" class="size-4 transition group-hover/link:translate-x-1" />
        </a>
    </div>
</article>
