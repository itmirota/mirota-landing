@extends('layouts.app')
@section('title', __('about.history.title').' | PT Mirota KSM')

@php
    $heroPhoto = file_exists(public_path('images/history/gedung-lama.jpg'))
        ? 'images/history/gedung-lama.jpg'
        : 'images/building.jpg';

    $gallery = collect(['galeri-1.jpg', 'galeri-2.jpg', 'galeri-3.jpg'])
        ->filter(fn ($f) => file_exists(public_path("images/history/$f")));
@endphp

@section('content')
<x-page-header :title="__('about.history.title')" :subtitle="__('about.history.subtitle')" />
<x-about-tabs />

{{-- Cerita awal --}}
<section class="bg-white pb-20 pt-20">
    <div class="mx-auto max-w-6xl px-6">

        <div class="grid gap-12 lg:grid-cols-12 lg:gap-x-16">
            <div class="lg:col-span-7">
                <div class="overflow-hidden pb-1">
                    <h2 class="text-3xl font-semibold leading-tight tracking-tight text-primary-dark md:text-4xl" data-reveal="mask">
                        {{ __('about.history.heading') }}
                    </h2>
                </div>
                <p class="mt-6 text-lg leading-8 text-slate-600" data-reveal style="--d: 160ms">{{ __('about.history.intro') }}</p>
            </div>

            <div class="grid grid-cols-3 gap-y-6 border-t border-slate-200 pt-6 lg:col-span-5 lg:grid-cols-1 lg:border-l lg:border-t-0 lg:pl-10 lg:pt-0">
                @foreach(trans('about.history.stats') as $stat)
                    <div data-reveal="zoom" style="--d: {{ 200 + $loop->index * 130 }}ms">
                        <div class="transition duration-300 hover:-translate-y-1">
                            <p class="text-3xl font-semibold tabular-nums text-primary" data-count>{{ $stat['value'] }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="group mt-16 overflow-hidden" data-reveal="wipe">
            <img src="{{ asset($heroPhoto) }}" alt="PT Mirota KSM"
                 class="aspect-[16/9] w-full object-cover transition duration-700 ease-out group-hover:scale-[1.04] sm:aspect-[21/9]"
                 data-parallax="0.05">
        </div>

    </div>
</section>

{{-- Arti nama --}}
<section class="overflow-x-clip bg-gray-50 py-20">
    <div class="mx-auto grid max-w-6xl gap-12 px-6 md:grid-cols-2 md:gap-0">
        @foreach(trans('about.history.names') as $name)
            <div class="{{ $loop->first ? 'md:pr-12' : 'md:border-l md:border-slate-200 md:pl-12' }}">
                <div class="group" data-reveal="{{ $loop->first ? 'left' : 'right' }}" style="--d: {{ $loop->index * 150 }}ms">
                    <h3 class="text-4xl font-semibold tracking-tight text-primary-dark transition duration-300 group-hover:translate-x-1.5 group-hover:text-primary">{{ $name['name'] }}</h3>
                    <p class="mt-2 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">{{ $name['expand'] }}</p>
                    <p class="mt-4 text-[15px] leading-7 text-slate-600">{{ $name['text'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Timeline --}}
<section class="overflow-x-clip bg-white py-20">
    <div class="container mx-auto px-6">

        <div class="overflow-hidden pb-1 text-center">
            <h2 class="text-3xl font-extrabold text-primary md:text-4xl" data-reveal="mask">
                {{ __('about.history.timeline_title') }}
            </h2>
        </div>

        <div class="relative mx-auto mt-16 max-w-6xl">

            {{-- Garis Timeline: ditarik dari atas ke bawah --}}
            <div class="absolute left-4 top-0 h-full w-0.5 bg-primary/20
                        md:left-1/2 md:-translate-x-1/2"
                 data-reveal="draw" style="--d: 100ms">
            </div>

            @foreach(trans('about.history.timeline') as $i => $item)

                @php
                    $isLeft = $i % 2 === 0;
                @endphp

                <div class="group/row relative mb-20 pl-12
                            md:grid md:grid-cols-2 md:gap-16 md:pl-0">

                    {{-- Titik Timeline --}}
                    <span class="absolute left-4 top-8 z-20 h-5 w-5
                                 -translate-x-1/2 rounded-full
                                 border-4 border-white bg-accent shadow
                                 transition-transform duration-300 group-hover/row:scale-125
                                 md:left-1/2"
                          data-reveal="pop">
                    </span>

                    {{-- Konten --}}
                    <div class="{{ $isLeft
                        ? 'md:col-start-1 md:pr-10 md:text-right'
                        : 'md:col-start-2 md:pl-10 md:text-left' }}"
                         data-reveal="{{ $isLeft ? 'left' : 'right' }}" style="--d: 120ms">

                        {{-- Tahun --}}
                        <h3 class="text-5xl font-light italic tracking-tight
                                   text-primary transition-colors duration-300
                                   group-hover/row:text-primary-dark md:text-6xl">
                            {{ $item['year'] }}
                        </h3>

                        {{-- Judul --}}
                        <h4 class="mt-3 text-xl font-bold text-primary-dark">
                            {{ $item['title'] }}
                        </h4>

                        {{-- Deskripsi --}}
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            {{ $item['text'] }}
                        </p>

                        @if(($item['draft'] ?? false) && app()->environment('local'))
                            <span class="mt-3 inline-block rounded bg-yellow-100
                                         px-2 py-1 text-xs text-yellow-800">
                                DRAF
                            </span>
                        @endif

                    </div>

                    {{-- Foto di samping titik timeline --}}
                    @if(!empty($item['image']))
                        <div class="{{ $isLeft
                            ? 'md:col-start-2 md:row-start-1 md:pl-10'
                            : 'md:col-start-1 md:row-start-1 md:pr-10' }}
                            mt-6 flex items-center justify-center
                            md:mt-0"
                             data-reveal="{{ $isLeft ? 'right' : 'left' }}" style="--d: 260ms">

                            <figure class="group w-full max-w-md overflow-hidden
                                           rounded-xl border-2 border-primary
                                           bg-slate-50 p-2 shadow-lg
                                           transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                                <div class="flex h-56 w-full items-center justify-center
                                            overflow-hidden bg-white md:h-64">

                                    <img
                                        src="{{ asset($item['image']) }}"
                                        alt="{{ $item['image_caption'] ?? $item['title'] }}"
                                        loading="lazy"
                                        class="h-full w-full object-contain transition duration-700 ease-out group-hover:scale-105"
                                    >

                                </div>

                                @if(!empty($item['image_caption']))
                                    <figcaption class="px-3 py-3 text-center
                                                       text-xs font-medium
                                                       text-slate-600">
                                        {{ $item['image_caption'] }}
                                    </figcaption>
                                @endif

                            </figure>

                        </div>
                    @endif

                </div>

            @endforeach

        </div>
    </div>
</section>

{{-- Galeri foto lama (tampil otomatis kalau fotonya ada) --}}
@if($gallery->isNotEmpty())
<section class="bg-gray-50 py-20">
    <div class="mx-auto max-w-6xl px-6">
        <div class="overflow-hidden pb-1">
            <h2 class="text-2xl font-semibold tracking-tight text-primary-dark md:text-3xl" data-reveal="mask">{{ __('about.history.gallery') }}</h2>
        </div>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($gallery as $file)
                <div class="group overflow-hidden" data-reveal="zoom" style="--d: {{ $loop->index * 130 }}ms">
                    <img src="{{ asset("images/history/$file") }}" alt=""
                         class="aspect-[4/3] w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection