@php
    $selectedInterest = old('interest', request('interest'));
    $selectedInterest = in_array($selectedInterest, $interests, true) ? $selectedInterest : null;
    $fieldClasses = 'w-full rounded-xl border border-forest-900/12 bg-white px-4 py-3 text-sm text-ink-700 shadow-sm outline-none transition placeholder:text-ink-300 focus:border-forest-500 focus:ring-2 focus:ring-forest-500/20';
    $labelClasses = 'mb-2 block text-xs font-semibold uppercase tracking-[0.14em] text-forest-800';
    $mapQuery = urlencode($site['address']);
@endphp

<x-layouts.app title="Contact us">
    <x-page-hero
        eyebrow="Contact us"
        title="Let’s grow something good together."
        description="Whether you want to buy produce, partner with our outgrowers, book a farm visit or ask a question, our team is ready to help."
        image="assets/images/cocoa-beans.jpg"
        image-alt="Dried cocoa beans in a jute sack"
    >
        <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm font-medium text-forest-800">
            <a href="mailto:{{ $site['email'] }}" class="inline-flex items-center gap-2 break-all transition hover:text-forest-600">
                <x-icon name="mail" class="size-4 shrink-0 text-forest-500" />
                {{ $site['email'] }}
            </a>
            <a href="tel:{{ $site['phone'] }}" class="inline-flex items-center gap-2 transition hover:text-forest-600">
                <x-icon name="phone" class="size-4 text-forest-500" />
                {{ $site['phone_display'] }}
            </a>
        </div>
    </x-page-hero>

    <section class="section-space bg-white">
        <div class="container-page grid items-start gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">
            <div class="reveal order-2 lg:order-1">
                <p class="eyebrow">Reach the farm</p>
                <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-forest-950 text-balance sm:text-4xl">
                    Visit, call or write — we answer.
                </h2>
                <p class="mt-4 text-base leading-7 text-ink-500">
                    Our farm office is open Monday to Saturday. For the quickest response on produce and livestock, call the farm manager directly.
                </p>

                <div class="mt-8 space-y-4">
                    <div class="flex gap-4 rounded-2xl border border-forest-900/8 bg-cream-50 p-5">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-sun-400 text-forest-950">
                            <x-icon name="pin" class="size-5" />
                        </span>
                        <div>
                            <p class="text-[0.6rem] font-semibold uppercase tracking-[0.18em] text-forest-600">Farm address</p>
                            <p class="mt-1.5 text-sm font-medium leading-6 text-forest-950">{{ $site['address'] }}</p>
                            <a
                                href="https://www.google.com/maps/search/?api=1&query={{ $mapQuery }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-forest-700 underline decoration-sun-400 decoration-2 underline-offset-4 transition hover:text-forest-500"
                            >
                                Get directions
                                <x-icon name="arrow-up-right" class="size-3.5" />
                            </a>
                        </div>
                    </div>

                    <div class="flex gap-4 rounded-2xl border border-forest-900/8 bg-cream-50 p-5">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-sun-400 text-forest-950">
                            <x-icon name="clock" class="size-5" />
                        </span>
                        <div>
                            <p class="text-[0.6rem] font-semibold uppercase tracking-[0.18em] text-forest-600">Opening hours</p>
                            <p class="mt-1.5 text-sm font-medium leading-6 text-forest-950">{{ $site['hours'] }}</p>
                            <p class="mt-1 text-xs text-ink-500">Farm visits are by appointment.</p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <a href="tel:{{ $site['farm_phone'] }}" class="group rounded-2xl border border-forest-900/8 bg-cream-50 p-5 transition hover:border-sun-400 hover:bg-white">
                            <span class="flex size-10 items-center justify-center rounded-full bg-forest-950 text-sun-300 transition group-hover:bg-forest-800">
                                <x-icon name="phone" class="size-4" />
                            </span>
                            <p class="mt-4 text-[0.6rem] font-semibold uppercase tracking-[0.18em] text-forest-600">Farm manager</p>
                            <p class="mt-1 text-sm font-semibold text-forest-950">{{ $site['farm_phone_display'] }}</p>
                            <p class="mt-0.5 text-xs text-ink-500">{{ $manager['name'] }}</p>
                        </a>

                        <a href="mailto:{{ $site['farm_email'] }}" class="group min-w-0 rounded-2xl border border-forest-900/8 bg-cream-50 p-5 transition hover:border-sun-400 hover:bg-white">
                            <span class="flex size-10 items-center justify-center rounded-full bg-forest-950 text-sun-300 transition group-hover:bg-forest-800">
                                <x-icon name="mail" class="size-4" />
                            </span>
                            <p class="mt-4 text-[0.6rem] font-semibold uppercase tracking-[0.18em] text-forest-600">Email the farm</p>
                            <p class="mt-1 break-all text-xs font-semibold text-forest-950">{{ $site['farm_email'] }}</p>
                        </a>
                    </div>
                </div>

                <div class="mt-8 rounded-3xl bg-forest-950 p-6 text-white">
                    <div class="flex items-center gap-4">
                        <img
                            src="{{ asset($manager['photo']) }}"
                            alt="Portrait of {{ $manager['name'] }}"
                            loading="lazy"
                            class="size-14 rounded-full border-2 border-sun-300/50 object-cover object-top"
                        >
                        <div>
                            <p class="font-display text-base font-semibold">{{ $manager['name'] }}</p>
                            <p class="text-[0.65rem] uppercase tracking-[0.14em] text-sun-300">{{ $manager['role'] }}</p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm leading-6 text-cream-200/70">
                        “For produce volumes, livestock and farm visits, talk to me directly. If I am in the field, leave a message and I will call you back.”
                    </p>
                </div>

                <div class="mt-6 flex items-center gap-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-forest-600">Follow the farm</p>
                    <div class="flex gap-2">
                        @foreach ($site['socials'] as $social)
                            <a
                                href="{{ $social['href'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Follow JP-Ubuntu on {{ $social['label'] }}"
                                class="flex size-9 items-center justify-center rounded-full border border-forest-900/10 bg-white text-forest-700 transition hover:border-forest-900 hover:bg-forest-950 hover:text-sun-300"
                            >
                                <x-social-icon :name="$social['icon']" class="size-4" />
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="reveal reveal-delay-1 order-1 lg:order-2">
                <div class="relative overflow-hidden rounded-[2rem] border border-forest-900/8 bg-cream-50 p-6 shadow-card sm:p-8">
                    <div class="sun-disc pointer-events-none absolute -right-14 -top-14 size-40 rounded-full opacity-60" aria-hidden="true"></div>
                    <div class="dot-pattern pointer-events-none absolute inset-0 opacity-20 [background-image:radial-gradient(circle_at_1px_1px,rgba(14,36,16,0.2)_1px,transparent_0)]" aria-hidden="true"></div>

                    <div class="relative">
                        <p class="eyebrow">Send a message</p>
                        <h2 class="mt-4 font-display text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl">
                            How can we help?
                        </h2>
                        <p class="mt-3 text-sm leading-6 text-ink-500">
                            Tell us a little about what you need. We usually respond within one working day.
                        </p>

                        @if (session('success'))
                            <div class="mt-6 flex items-start gap-3 rounded-2xl border border-forest-500/20 bg-white p-4 text-sm leading-6 text-forest-800" role="status">
                                <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-forest-600 text-white">
                                    <x-icon name="check" class="size-3.5" />
                                </span>
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm leading-6 text-red-700" role="alert">
                                <p class="font-semibold">Please check the highlighted fields.</p>
                                <ul class="mt-2 list-disc space-y-1 pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.submit') }}" method="POST" class="mt-6 space-y-5" data-contact-form>
                            @csrf

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="name" class="{{ $labelClasses }}">Full name <span class="text-red-500">*</span></label>
                                    <input
                                        id="name"
                                        name="name"
                                        type="text"
                                        value="{{ old('name') }}"
                                        required
                                        autocomplete="name"
                                        placeholder="Your name"
                                        @class([$fieldClasses, 'border-red-400 focus:border-red-500 focus:ring-red-500/20' => $errors->has('name')])
                                    >
                                    @error('name')
                                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="{{ $labelClasses }}">Email address <span class="text-red-500">*</span></label>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email') }}"
                                        required
                                        autocomplete="email"
                                        placeholder="you@example.com"
                                        @class([$fieldClasses, 'border-red-400 focus:border-red-500 focus:ring-red-500/20' => $errors->has('email')])
                                    >
                                    @error('email')
                                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="phone" class="{{ $labelClasses }}">Phone number <span class="font-normal normal-case tracking-normal text-ink-400">(optional)</span></label>
                                    <input
                                        id="phone"
                                        name="phone"
                                        type="tel"
                                        value="{{ old('phone') }}"
                                        autocomplete="tel"
                                        placeholder="0800 000 0000"
                                        @class([$fieldClasses, 'border-red-400 focus:border-red-500 focus:ring-red-500/20' => $errors->has('phone')])
                                    >
                                    @error('phone')
                                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="interest" class="{{ $labelClasses }}">I am interested in <span class="text-red-500">*</span></label>
                                    <select
                                        id="interest"
                                        name="interest"
                                        required
                                        @class([$fieldClasses, 'border-red-400 focus:border-red-500 focus:ring-red-500/20' => $errors->has('interest')])
                                    >
                                        <option value="" disabled {{ $selectedInterest ? '' : 'selected' }}>Select an option</option>
                                        @foreach ($interests as $interest)
                                            <option value="{{ $interest }}" @selected($selectedInterest === $interest)>{{ $interest }}</option>
                                        @endforeach
                                    </select>
                                    @error('interest')
                                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="message" class="{{ $labelClasses }}">Your message <span class="text-red-500">*</span></label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="5"
                                    required
                                    placeholder="Volumes, timelines, questions or a visit date — tell us what you have in mind."
                                    @class([$fieldClasses, 'resize-y', 'border-red-400 focus:border-red-500 focus:ring-red-500/20' => $errors->has('message')])
                                >{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <p class="max-w-xs text-xs leading-5 text-ink-400">
                                    We only use your details to respond to this enquiry. No lists, no spam.
                                </p>
                                <button type="submit" class="btn btn-primary w-full justify-center sm:w-auto">
                                    <span data-submit-label>Send message</span>
                                    <x-icon name="arrow-right" class="size-4" />
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
