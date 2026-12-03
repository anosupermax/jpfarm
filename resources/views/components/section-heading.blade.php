@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'light' => false,
    'align' => 'left',
])

<div @class(['max-w-2xl', 'mx-auto text-center' => $align === 'center'])>
    @if ($eyebrow)
        <p @class([$light ? 'eyebrow-light' : 'eyebrow', 'justify-center' => $align === 'center'])>
            {{ $eyebrow }}
        </p>
    @endif

    <h2 @class([
        'mt-5 font-display text-3xl font-bold tracking-tight text-balance sm:text-4xl lg:text-[2.65rem]',
        'text-white' => $light,
        'text-forest-950' => ! $light,
    ])>
        {{ $title }}
    </h2>

    @if ($description)
        <p @class([
            'mt-5 text-base leading-7 text-pretty',
            'text-cream-200/75' => $light,
            'text-ink-500' => ! $light,
        ])>
            {{ $description }}
        </p>
    @endif

    {{ $slot }}
</div>
