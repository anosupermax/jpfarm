@props([
    'member',
    'showBio' => false,
])

<article class="group">
    <div class="relative overflow-hidden rounded-[1.75rem] bg-forest-100">
        <img
            src="{{ asset($member['photo']) }}"
            alt="Portrait of {{ $member['name'] }}"
            loading="lazy"
            class="aspect-[4/5] w-full object-cover object-top transition duration-500 group-hover:scale-[1.03]"
        >

        <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1.5 text-[0.6rem] font-semibold uppercase tracking-[0.16em] text-forest-800 shadow-sm backdrop-blur">
            {{ $member['tag'] }}
        </span>

        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-forest-950 via-forest-950/65 to-transparent px-5 pb-5 pt-16">
            <p class="font-display text-lg font-semibold leading-tight text-white">{{ $member['name'] }}</p>
            <p class="mt-1 text-[0.7rem] font-medium uppercase tracking-[0.14em] text-sun-300">{{ $member['role'] }}</p>
        </div>
    </div>

    @if ($showBio)
        <p class="mt-4 text-sm leading-6 text-ink-500">{{ $member['bio'] }}</p>
    @endif

    <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium text-ink-500">
        <a href="mailto:{{ $member['email'] }}" class="inline-flex items-center gap-1.5 break-all transition hover:text-forest-800">
            <x-icon name="mail" class="size-3.5 shrink-0 text-forest-500" />
            Email
        </a>
    </div>
</article>
