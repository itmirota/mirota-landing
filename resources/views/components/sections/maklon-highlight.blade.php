<section class="bg-primary-dark py-24 text-white">
    <div class="mx-auto max-w-6xl px-6">

        <div class="max-w-2xl">
            <p class="text-xs font-medium uppercase tracking-[0.14em] text-white/60" data-reveal>{{ __('nav.maklon') }}</p>

            <div class="mt-4 overflow-hidden pb-1">
                <h2 class="text-3xl font-semibold leading-tight tracking-tight md:text-4xl" data-reveal="mask" style="--d: 100ms">
                    {{ __('home.maklon_title') }}
                </h2>
            </div>

            <p class="mt-5 text-[15px] leading-7 text-white/75" data-reveal style="--d: 240ms">
                {{ __('home.maklon_text') }}
            </p>

            <div class="mt-9 flex flex-wrap items-center gap-x-8 gap-y-4" data-reveal style="--d: 360ms">
                <a href="{{ route('maklon') }}"
                   class="rounded-sm bg-white px-6 py-3 text-sm font-semibold text-primary-dark transition duration-300 hover:-translate-y-0.5 hover:bg-sky">
                    {{ __('home.maklon_button') }}
                </a>

                <a href="{{ route('contact', ['type' => 'maklon']) }}"
                   class="group inline-flex items-center gap-2 text-sm font-semibold underline decoration-white/40 underline-offset-4 transition-colors hover:decoration-white">
                    {{ __('home.maklon_contact') }}
                    <x-icon-arrow class="transition-transform duration-300 group-hover:translate-x-1.5" />
                </a>
            </div>
        </div>

        <div class="mt-16 grid gap-x-10 gap-y-8 md:grid-cols-3">
            @foreach(trans('home.maklon_points') as $point)
                <div class="group relative pt-5" data-reveal style="--d: {{ $loop->index * 140 }}ms">
                    <span class="reveal-line absolute inset-x-0 top-0 h-px bg-white/25 transition-colors duration-300 group-hover:bg-white/80" aria-hidden="true"></span>
                    <h3 class="text-base font-semibold transition-transform duration-300 group-hover:translate-x-1.5">{{ $point['title'] }}</h3>
                    <p class="mt-2 text-sm leading-6 text-white/70 transition-colors duration-300 group-hover:text-white/90">{{ $point['text'] }}</p>
                </div>
            @endforeach
        </div>

    </div>
</section>
