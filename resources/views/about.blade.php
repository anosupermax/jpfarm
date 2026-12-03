<x-layouts.app title="About us">
    <x-page-hero
        eyebrow="About JP-Ubuntu"
        title="We grow food. And we grow the people around it."
        description="JP-Ubuntu Integrated Farms is a Nigerian farm with a simple conviction: when we farm together, everyone eats better. We cultivate crops, raise livestock and support the communities that make our work possible."
        image="assets/images/yam-barn.jpg"
        image-alt="Yam tubers stacked in a traditional barn"
    >
        <div class="mt-8 flex flex-wrap items-center gap-3">
            <a href="{{ route('farms') }}" class="btn btn-primary">
                Explore our farms
                <x-icon name="arrow-right" class="size-4" />
            </a>
            <a href="#team" class="btn btn-outline">
                Meet the team
            </a>
        </div>
    </x-page-hero>

    <section class="section-space relative overflow-hidden bg-white">
        <div class="pointer-events-none absolute -right-28 top-20 size-80 rounded-full bg-cream-100" aria-hidden="true"></div>

        <div class="container-page relative grid items-start gap-14 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
            <div class="reveal relative mx-auto w-full max-w-lg lg:sticky lg:top-28">
                <div class="sun-disc absolute -left-6 -top-6 size-28 rounded-full opacity-90" aria-hidden="true"></div>

                <div class="photo-arch relative overflow-hidden border-[8px] border-white shadow-soft">
                    <img
                        src="{{ asset('assets/images/cocoa-pods.jpg') }}"
                        alt="Ripe cocoa pods growing on a tree"
                        loading="lazy"
                        class="aspect-[4/5] w-full object-cover"
                    >
                </div>

                <div class="absolute -bottom-8 -right-4 w-44 overflow-hidden rounded-3xl border-[7px] border-white shadow-xl sm:w-52">
                    <img
                        src="{{ asset('assets/images/maize-field.jpg') }}"
                        alt="A healthy maize field under an open sky"
                        loading="lazy"
                        class="aspect-square w-full object-cover"
                    >
                </div>

                <div class="absolute -left-4 top-8 rotate-[-6deg] rounded-2xl bg-forest-950 px-5 py-4 text-white shadow-xl">
                    <p class="text-[0.55rem] font-semibold uppercase tracking-[0.2em] text-sun-300">A division of</p>
                    <p class="mt-1 max-w-[9rem] font-display text-sm font-semibold leading-tight">{{ $site['parent'] }}</p>
                </div>
            </div>

            <div class="reveal reveal-delay-1">
                <p class="eyebrow">Our story</p>
                <h2 class="mt-5 font-display text-3xl font-bold tracking-tight text-forest-950 text-balance sm:text-4xl lg:text-[2.65rem]">
                    Built on good soil, honest work and the Ubuntu spirit.
                </h2>

                <div class="prose-farm mt-6">
                    <p>
                        JP-Ubuntu Integrated Farms Ltd is the agriculture division of JP Hexagon Services Ltd. From our base in Abuja, we grow cocoa, cassava, yam, maize, rice and horticulture, and raise goats, sheep and pigs — bringing crops, livestock and value addition together on one integrated farm.
                    </p>
                    <p>
                        Ubuntu means <em>I am because we are</em>. It shapes how we hire, how we work with outgrowers and how we treat the land. A farm is never just a business: it is a neighbour, an employer, a school and a source of food for the community around it.
                    </p>
                    <p>
                        That is why we invest in people as carefully as we invest in seed and stock. We train young farmers, support smallholders with inputs and market access, and keep learning so that every season is better than the last.
                    </p>
                </div>

                <div class="mt-8 rounded-2xl border-l-4 border-sun-400 bg-cream-50 p-6">
                    <p class="font-display text-lg font-semibold leading-7 text-forest-950">
                        “Feeding Africa is possible — and it starts with farms that put people first.”
                    </p>
                    <p class="mt-3 text-sm text-ink-500">
                        {{ $team[0]['name'] }}, {{ $team[0]['role'] }}
                    </p>
                </div>

                <dl class="mt-8 grid gap-4 sm:grid-cols-3">
                    @foreach ([
                        ['label' => 'Based in', 'value' => 'Abuja, FCT'],
                        ['label' => 'Part of', 'value' => 'JP Hexagon Services'],
                        ['label' => 'Our cause', 'value' => 'Food security'],
                    ] as $fact)
                        <div class="rounded-2xl bg-cream-50 p-4">
                            <dt class="text-[0.6rem] font-semibold uppercase tracking-[0.18em] text-forest-600">{{ $fact['label'] }}</dt>
                            <dd class="mt-1.5 text-sm font-semibold leading-5 text-forest-950">{{ $fact['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <section class="section-space relative overflow-hidden bg-cream-100">
        <div class="pointer-events-none absolute -left-20 top-0 size-64 rounded-full bg-white/70" aria-hidden="true"></div>

        <div class="container-page relative">
            <x-section-heading
                eyebrow="What drives us"
                title="A clear mission, and a future worth growing for."
                description="We farm for today’s plate and tomorrow’s possibility. These two commitments guide every acre we tend."
                align="center"
            />

            <div class="mt-12 grid gap-6 md:grid-cols-2">
                <article class="reveal relative overflow-hidden rounded-[2rem] bg-forest-950 p-8 text-white shadow-soft sm:p-10">
                    <div class="field-pattern pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
                    <div class="sun-disc pointer-events-none absolute -right-10 -top-12 size-40 rounded-full opacity-20" aria-hidden="true"></div>

                    <div class="relative">
                        <span class="flex size-12 items-center justify-center rounded-full bg-sun-400 text-forest-950">
                            <x-icon name="seedling" class="size-6" />
                        </span>
                        <p class="mt-7 text-[0.65rem] font-semibold uppercase tracking-[0.22em] text-sun-300">Our mission</p>
                        <h3 class="mt-2 font-display text-2xl font-semibold leading-tight text-white">To grow safe, traceable food and dependable livelihoods.</h3>
                        <p class="mt-4 text-sm leading-7 text-cream-200/70">
                            We combine modern agronomy, responsible livestock care and close-to-farm processing to produce food that families can trust — while creating fair work and shared value for the people who grow it.
                        </p>
                    </div>
                </article>

                <article class="reveal reveal-delay-1 relative overflow-hidden rounded-[2rem] bg-sun-400 p-8 text-forest-950 shadow-soft sm:p-10">
                    <div class="dot-pattern pointer-events-none absolute inset-0 opacity-30 [background-image:radial-gradient(circle_at_1px_1px,rgba(14,36,16,0.25)_1px,transparent_0)]" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-14 -right-10 size-52 rounded-full border-[2rem] border-forest-950/10" aria-hidden="true"></div>

                    <div class="relative">
                        <span class="flex size-12 items-center justify-center rounded-full bg-forest-950 text-sun-300">
                            <x-icon name="sun" class="size-6" />
                        </span>
                        <p class="mt-7 text-[0.65rem] font-semibold uppercase tracking-[0.22em] text-forest-700">Our vision</p>
                        <h3 class="mt-2 font-display text-2xl font-semibold leading-tight">A connected farm sector where no harvest or household is left behind.</h3>
                        <p class="mt-4 text-sm leading-7 text-forest-900/75">
                            We see a future where Nigerian farms feed Nigerian tables first, where young people choose agriculture with pride, and where neighbours prosper together — one field, one herd and one partnership at a time.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-forest-950 py-16 text-white sm:py-20">
        <div class="field-pattern pointer-events-none absolute inset-0 opacity-50" aria-hidden="true"></div>
        <div class="sun-disc pointer-events-none absolute -right-20 -top-20 size-72 rounded-full opacity-15" aria-hidden="true"></div>

        <div class="container-page relative grid gap-12 lg:grid-cols-[1fr_auto] lg:items-center">
            <div class="reveal">
                <p class="eyebrow-light">Ubuntu, in practice</p>
                <blockquote class="mt-5 max-w-2xl">
                    <p class="font-display text-3xl font-semibold leading-tight text-white text-balance sm:text-4xl">
                        “A harvest is only good when everyone along the chain can share in it.”
                    </p>
                </blockquote>
                <p class="mt-5 max-w-xl text-base leading-7 text-cream-200/65">
                    From the field hands who tend our crops to the outgrowers who trust us with their produce, we measure success by what stays in the community.
                </p>
            </div>

            <dl class="reveal reveal-delay-2 grid grid-cols-2 gap-x-8 gap-y-6">
                @foreach ($stats as $stat)
                    <div class="border-l border-white/15 pl-5">
                        <dd class="font-display text-3xl font-bold text-sun-300">{{ $stat['value'] }}{{ $stat['suffix'] }}</dd>
                        <dt class="mt-1 text-[0.6rem] font-semibold uppercase tracking-[0.18em] text-cream-200/60">{{ $stat['label'] }}</dt>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="section-space bg-white">
        <div class="container-page">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <x-section-heading
                    eyebrow="Our values"
                    title="Four things we refuse to compromise."
                    description="They are not posters on a wall. They show up in how we plant, how we pay and how we show up for one another."
                />

                <a href="{{ route('contact') }}" class="group inline-flex items-center gap-2 text-sm font-semibold text-forest-800 transition hover:text-forest-600">
                    Work with us
                    <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" />
                </a>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($values as $value)
                    <article class="reveal {{ $loop->index > 0 ? 'reveal-delay-'.min($loop->index, 3) : '' }} group relative flex h-full flex-col rounded-[1.75rem] border border-forest-900/8 bg-cream-50 p-6 transition duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-card">
                        <div class="flex items-center justify-between">
                            <span class="flex size-12 items-center justify-center rounded-full bg-white text-forest-700 shadow-sm transition group-hover:bg-sun-400 group-hover:text-forest-950">
                                <x-icon :name="$value['icon']" class="size-5" />
                            </span>
                            <span class="font-display text-2xl font-bold text-forest-950/10">0{{ $loop->iteration }}</span>
                        </div>
                        <h3 class="mt-6 font-display text-lg font-semibold text-forest-950">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-ink-500">{{ $value['summary'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="team" class="section-space relative scroll-mt-24 overflow-hidden bg-cream-50">
        <div class="pointer-events-none absolute -right-20 top-16 size-72 rounded-full border-[3rem] border-white/70" aria-hidden="true"></div>

        <div class="container-page relative">
            <x-section-heading
                eyebrow="The team"
                title="People who know the farm by heart."
                description="A compact leadership team spanning engineering, finance, laboratory science and law — united by a love for agriculture and service."
                align="center"
            />

            <div class="mt-12 grid gap-5 md:grid-cols-2">
                @foreach ($team as $member)
                    <article class="reveal {{ $loop->index > 0 ? 'reveal-delay-'.min($loop->index, 3) : '' }} flex gap-5 rounded-[1.75rem] border border-forest-900/8 bg-white p-5 shadow-card sm:gap-6 sm:p-6">
                        <div class="w-28 shrink-0 self-start overflow-hidden rounded-2xl bg-forest-100 sm:w-36">
                            <img
                                src="{{ asset($member['photo']) }}"
                                alt="Portrait of {{ $member['name'] }}"
                                loading="lazy"
                                class="aspect-[4/5] w-full object-cover object-top"
                            >
                        </div>

                        <div class="min-w-0">
                            <span class="text-[0.55rem] font-semibold uppercase tracking-[0.2em] text-forest-600">{{ $member['tag'] }}</span>
                            <h3 class="mt-1.5 font-display text-lg font-semibold leading-tight text-forest-950">{{ $member['name'] }}</h3>
                            <p class="mt-1 text-[0.65rem] font-medium uppercase tracking-[0.12em] text-forest-600">{{ $member['role'] }}</p>
                            <p class="mt-3 text-sm leading-6 text-ink-500">{{ $member['bio'] }}</p>

                            <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs font-medium text-ink-500">
                                <a href="mailto:{{ $member['email'] }}" class="inline-flex items-center gap-1.5 transition hover:text-forest-800">
                                    <x-icon name="mail" class="size-3.5 text-forest-500" />
                                    Email
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-5 rounded-[1.75rem] border border-dashed border-forest-900/15 bg-white/60 px-6 py-6 text-center sm:flex-row sm:text-left">
                <p class="text-sm leading-6 text-ink-500">
                    <span class="font-semibold text-forest-900">Need a specific person?</span>
                    Our contact page routes every enquiry to the right desk.
                </p>
                <a href="{{ route('contact') }}" class="btn btn-outline shrink-0">Contact the team</a>
            </div>
        </div>
    </section>

    <x-cta-band
        class="bg-cream-50"
        eyebrow="Grow with us"
        heading="There is room at the table for you."
        text="Whether you are buying produce, supplying inputs, farming as an outgrower or simply curious about the farm, we would love to hear from you."
        image="assets/images/sheep-pen.jpg"
        image-alt="White sheep resting in a clean pen"
    />
</x-layouts.app>
