@props(['member'])

@php
    $memberPayload = json_encode([
        'photo' => asset($member['photo']),
        'name' => $member['name'],
        'position' => $member['role'],
        'biography' => $member['bio'],
        'emails' => [$member['email']],
        'phones' => $member['phones'] ?? [],
    ]);
@endphp

<div>
    <button
        type="button"
        data-team-open
        data-member="{{ $memberPayload }}"
        class="group relative aspect-[4/5] w-full overflow-hidden rounded-2xl bg-white ring-1 ring-forest-900/10"
        aria-label="View profile of {{ $member['name'] }}"
    >
        <img
            src="{{ asset($member['photo']) }}"
            alt="Portrait of {{ $member['name'] }}"
            loading="lazy"
            class="size-full object-cover object-top transition duration-300 group-hover:scale-[1.03]"
        >
        <span class="absolute inset-x-0 bottom-0 flex items-center justify-center gap-1.5 bg-gradient-to-t from-forest-950/85 to-transparent pb-3 pt-10 text-xs font-semibold text-white opacity-0 transition group-hover:opacity-100">
            <x-icon name="eye" class="size-4 text-sun-300" />
            View profile
        </span>
    </button>

    <div class="mt-3">
        <p class="text-sm font-semibold leading-5 text-forest-950">{{ $member['name'] }}</p>
        <p class="mt-1 text-xs leading-5 text-ink-500">{{ $member['role'] }}</p>
        <a href="mailto:{{ $member['email'] }}" class="mt-1 block break-all text-xs font-medium leading-5 text-forest-600 transition hover:text-forest-800">
            {{ $member['email'] }}
        </a>
    </div>
</div>
