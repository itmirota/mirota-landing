@php
    $photo = file_exists(public_path('images/history/gedung-lama.jpg'))
        ? 'images/history/gedung-lama.jpg'
        : 'images/building.jpg';
@endphp

<section class="bg-gray-50 py-24">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 lg:grid-cols-12 lg:gap-x-16">

        <div class="group overflow-hidden lg:col-span-7" data-reveal="wipe">
            <img src="{{ asset($photo) }}" alt="PT Mirota KSM" loading="lazy"
                 class="aspect-[5/4] w-full object-cover transition duration-700 ease-out group-hover:scale-[1.04]"
                 data-parallax="0.05">
        </div>

        <div class="lg:col-span-5">
            <p class="text-xs font-medium uppercase tracking-[0.14em] text-slate-500" data-reveal style="--d: 150ms">{{ __('home.about_label') }}</p>

            <div class="mt-4 overflow-hidden pb-1">
                <h2 class="text-3xl font-semibold leading-tight tracking-tight text-primary-dark md:text-4xl" data-reveal="mask" style="--d: 220ms">
                    {{ __('home.about_title') }}
                </h2>
            </div>

            <p class="mt-5 text-[15px] leading-7 text-slate-600" data-reveal style="--d: 340ms">{{ __('home.about_text') }}</p>

            <div class="mt-10 grid grid-cols-3 border-t border-slate-200 pt-6">
                @foreach(trans('about.history.stats') as $stat)
                    <div class="{{ $loop->first ? '' : 'border-l border-slate-200 pl-5' }}"
                         data-reveal="zoom" style="--d: {{ 460 + $loop->index * 120 }}ms">
                        <div class="transition duration-300 hover:-translate-y-1">
                            <p class="text-3xl font-semibold tabular-nums text-primary" data-count>{{ $stat['value'] }}</p>
                            <p class="mt-1 text-xs leading-5 text-slate-500">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <a href="{{ route('about.history') }}"
               class="group mt-10 inline-flex items-center gap-2 text-sm font-semibold text-primary underline decoration-primary/30 underline-offset-4 transition-colors hover:decoration-primary"
               data-reveal style="--d: 760ms">
                {{ __('home.about_button') }}
                <x-icon-arrow class="transition-transform duration-300 group-hover:translate-x-1.5" />
            </a>
        </div>

    </div>
</section>
