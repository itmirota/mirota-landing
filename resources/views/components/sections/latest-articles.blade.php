@props(['articles'])

@if($articles->isNotEmpty())
@php
    $lead = $articles->first();
    $rest = $articles->slice(1);
@endphp
<section class="bg-white py-24">
    <div class="mx-auto max-w-6xl px-6">

        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div class="overflow-hidden pb-1">
                <h2 class="text-3xl font-semibold leading-tight tracking-tight text-primary-dark md:text-4xl" data-reveal="mask">
                    {{ __('home.articles_title') }}
                </h2>
            </div>
            <a href="{{ route('article.index') }}"
               class="group inline-flex items-center gap-2 text-sm font-semibold text-primary underline decoration-primary/30 underline-offset-4 transition-colors hover:decoration-primary"
               data-reveal style="--d: 200ms">
                {{ __('home.articles_all') }}
                <x-icon-arrow class="transition-transform duration-300 group-hover:translate-x-1.5" />
            </a>
        </div>

        <div class="mt-10 grid gap-x-12 gap-y-10 lg:grid-cols-12">

            {{-- Artikel utama --}}
            <a href="{{ route('article.show', $lead->slug) }}" class="group block lg:col-span-7">
                @if($lead->coverUrl())
                    <div class="overflow-hidden" data-reveal="wipe">
                        <img src="{{ $lead->coverUrl() }}" alt="{{ $lead->localized('title') }}" loading="lazy"
                             class="aspect-[3/2] w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                    </div>
                @endif
                <div data-reveal style="--d: 200ms">
                    <p class="{{ $lead->coverUrl() ? 'mt-5' : '' }} text-xs uppercase tracking-[0.12em] text-slate-500">
                        {{ __('article.categories.'.$lead->category) }}
                        <span class="mx-1.5 text-slate-300">/</span>
                        {{ $lead->published_at?->translatedFormat('d F Y') }}
                    </p>
                    <h3 class="mt-2 text-xl font-semibold leading-snug text-slate-900 transition-colors duration-300 group-hover:text-primary md:text-3xl">
                        {{ $lead->localized('title') }}
                    </h3>
                    <p class="mt-3 line-clamp-3 text-[15px] leading-7 text-slate-600">{{ $lead->localized('excerpt') }}</p>
                </div>
            </a>

            {{-- Artikel lainnya --}}
            @if($rest->isNotEmpty())
                <div class="lg:col-span-5">
                    @foreach($rest as $article)
                        <a href="{{ route('article.show', $article->slug) }}"
                           data-reveal="right" style="--d: {{ 250 + $loop->index * 140 }}ms"
                           class="group block {{ $loop->first ? '' : 'border-t border-slate-200 pt-8' }} {{ $loop->last ? '' : 'pb-8' }}">
                            <p class="text-xs uppercase tracking-[0.12em] text-slate-500">
                                {{ __('article.categories.'.$article->category) }}
                                <span class="mx-1.5 text-slate-300">/</span>
                                {{ $article->published_at?->translatedFormat('d F Y') }}
                            </p>
                            <h3 class="mt-2 text-lg font-semibold leading-snug text-slate-900 transition duration-300 group-hover:translate-x-1.5 group-hover:text-primary">
                                {{ $article->localized('title') }}
                            </h3>
                            <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600">{{ $article->localized('excerpt') }}</p>
                        </a>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</section>
@endif
