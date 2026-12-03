@props(['banners' => collect()])

@php
    $slides = collect($banners)->map(fn ($b) => [
        'desktop' => asset('storage/'.$b->image),
        'mobile'  => $b->image_mobile ? asset('storage/'.$b->image_mobile) : null,
        'alt'     => $b->alt ?: 'PT Mirota KSM',
        'link'    => $b->link,
    ])->values();

    // Belum ada banner di panel: pakai foto bawaan yang dipakai hero sebelumnya.
    if ($slides->isEmpty()) {
        $slides = collect([[
            'desktop' => asset('images/building.jpg'),
            'mobile'  => null,
            'alt'     => 'PT Mirota KSM',
            'link'    => null,
        ]]);
    }

    $count     = $slides->count();
    $hasMobile = $slides->contains(fn ($s) => $s['mobile']);
@endphp

<section x-data="heroBanner({{ $count }})"
         @mouseenter="stop()" @mouseleave="play()"
         @touchstart.passive="tx = $event.touches[0].clientX; stop()"
         @touchend="swipe($event); play()"
         class="relative max-h-screen w-full overflow-hidden bg-slate-200 {{ $hasMobile ? 'aspect-[4/5]' : 'aspect-[4/3]' }} sm:aspect-[16/9] xl:aspect-[2/1]"
         aria-roledescription="carousel">

    {{-- Judul untuk mesin pencari dan pembaca layar (tidak terlihat) --}}
    <h1 class="sr-only">{{ __('home.hero_title') }}</h1>

    @foreach($slides as $k => $slide)
        <div class="absolute inset-0 transition-opacity duration-700"
             :class="i === {{ $k }} ? 'z-10 opacity-100' : 'pointer-events-none z-0 opacity-0'"
             @if($k > 0) aria-hidden="true" :aria-hidden="i !== {{ $k }}" @endif>

            @if($slide['link'])
                <a href="{{ $slide['link'] }}" class="block h-full w-full">
            @endif

            <picture>
                @if($slide['mobile'])
                    <source media="(max-width: 639px)" srcset="{{ $slide['mobile'] }}">
                @endif
                <img src="{{ $slide['desktop'] }}" alt="{{ $slide['alt'] }}" draggable="false"
                     class="h-full w-full object-cover object-center"
                     @if($k === 0) fetchpriority="high" @else loading="lazy" @endif>
            </picture>

            @if($slide['link'])
                </a>
            @endif
        </div>
    @endforeach

    @if($count > 1)
        {{-- Bayangan tipis di tepi bawah agar kontrol tetap terbaca di atas foto apa pun --}}
        <div class="pointer-events-none absolute inset-x-0 bottom-0 z-10 h-28 bg-linear-to-t from-black/30 to-transparent"></div>

        <div class="absolute inset-x-0 bottom-0 z-20">
            <div class="mx-auto flex max-w-6xl items-end justify-between px-6 pb-5">

                {{-- Penanda slide --}}
                <div class="flex items-center gap-x-1">
                    @foreach($slides as $k => $slide)
                        <button type="button" @click="go({{ $k }}); play()" aria-label="Slide {{ $k + 1 }}"
                                class="group py-3">
                            <span class="block h-0.5 w-9 transition-colors"
                                  :class="i === {{ $k }} ? 'bg-white' : 'bg-white/40 group-hover:bg-white/70'"></span>
                        </button>
                    @endforeach
                </div>

                {{-- Nomor dan panah --}}
                <div class="flex items-center gap-4 text-white">
                    <span class="text-xs tabular-nums tracking-wider"
                          x-text="String(i + 1).padStart(2, '0') + ' / ' + String(n).padStart(2, '0')"></span>
                    <button type="button" @click="prev(); play()" aria-label="Previous"
                            class="p-1 text-white/80 transition-colors hover:text-white">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                    </button>
                    <button type="button" @click="next(); play()" aria-label="Next"
                            class="p-1 text-white/80 transition-colors hover:text-white">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </button>
                </div>

            </div>
        </div>
    @endif
</section>