{{-- Profile viewer opened when a team member photo is clicked. --}}
<div
    data-team-modal
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-forest-950/95 p-4 backdrop-blur-sm sm:p-8"
    role="dialog"
    aria-modal="true"
    aria-label="Team member profile"
>
    <div class="relative max-h-full w-full max-w-4xl overflow-y-auto rounded-3xl bg-white shadow-soft">
        <button
            type="button"
            data-team-close
            class="absolute right-4 top-4 z-10 flex size-10 items-center justify-center rounded-full bg-forest-950/70 text-white transition hover:bg-sun-400 hover:text-forest-950"
            aria-label="Close profile"
        >
            <x-icon name="close" class="size-5" />
        </button>

        <div class="grid md:grid-cols-5">
            <div class="flex items-center justify-center bg-forest-950 p-6 md:col-span-2 md:p-8">
                <img
                    data-team-photo
                    src=""
                    alt=""
                    class="max-h-[38vh] w-auto max-w-full rounded-2xl object-contain md:max-h-[70vh]"
                >
            </div>

            <div class="p-7 sm:p-9 md:col-span-3">
                <p data-team-position class="text-xs font-semibold uppercase tracking-[0.3em] text-forest-600"></p>
                <h2 data-team-name class="mt-3 font-display text-2xl font-bold tracking-tight text-forest-950 sm:text-3xl"></h2>
                <p data-team-bio class="mt-5 text-sm leading-7 text-ink-600"></p>

                <div data-team-contacts class="mt-7 space-y-3"></div>

                <a href="{{ route('contact') }}" class="btn btn-primary mt-8">
                    Reach out via our contact page
                    <x-icon name="arrow-right" class="size-4 text-sun-300" />
                </a>
            </div>
        </div>
    </div>
</div>
