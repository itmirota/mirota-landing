@props(['title', 'subtitle' => null, 'label' => null])

<section class="bg-primary-dark pb-14 pt-36 text-white lg:pb-16">
    <div class="mx-auto max-w-6xl px-6">
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-sky-200">
            {{ $label ?? __('nav.about') }}
        </p>

        <h1 class="mt-4 max-w-3xl text-3xl font-semibold leading-tight tracking-tight md:text-5xl">
            {{ $title }}
        </h1>

        @if($subtitle)
            <p class="mt-5 max-w-xl text-[15px] leading-7 text-white/80">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
