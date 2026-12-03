<section class="bg-gray-50 py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="relative pt-12" data-reveal>
            <span class="reveal-line absolute inset-x-0 top-0 h-px bg-slate-300" aria-hidden="true"></span>

            <div class="overflow-hidden pb-1">
                <h2 class="max-w-3xl text-4xl font-semibold leading-tight tracking-tight text-primary-dark lg:text-5xl" data-reveal="mask" style="--d: 150ms">
                    {{ __('home.cta_title') }}
                </h2>
            </div>

            <p class="mt-6 max-w-xl text-[15px] leading-7 text-slate-600" data-reveal style="--d: 300ms">{{ __('home.cta_text') }}</p>

            <div class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4" data-reveal style="--d: 420ms">
                <a href="{{ route('contact') }}"
                   class="rounded-sm bg-primary px-6 py-3 text-sm font-semibold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-primary-dark">
                    {{ __('nav.contact') }}
                </a>
                <a href="{{ route('visit') }}"
                   class="group inline-flex items-center gap-2 text-sm font-semibold text-primary underline decoration-primary/30 underline-offset-4 transition-colors hover:decoration-primary">
                    {{ __('nav.visit') }}
                    <x-icon-arrow class="transition-transform duration-300 group-hover:translate-x-1.5" />
                </a>
            </div>
        </div>
    </div>
</section>
