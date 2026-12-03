@extends('layouts.app')
@section('title', __('about.vision.title').' | PT Mirota KSM')

@section('content')
<x-page-header :title="__('about.vision.title')" :subtitle="__('about.vision.subtitle')" />
<x-about-tabs />

{{-- Visi dan misi --}}
<section class="bg-white py-20">
    <div class="mx-auto grid max-w-6xl gap-14 px-6 lg:grid-cols-12 lg:gap-x-16">

        <div class="lg:col-span-5">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">{{ __('about.vision.vision_label') }}</p>
            <p class="mt-4 text-2xl font-semibold leading-snug text-primary-dark md:text-3xl">
                {{ __('about.vision.vision') }}
            </p>
        </div>

        <div class="lg:col-span-7">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">{{ __('about.vision.mission_label') }}</p>
            <ol class="mt-4 grid gap-x-10 gap-y-5 md:grid-cols-2">
                @foreach(trans('about.vision.missions') as $i => $mission)
                    <li class="flex gap-4">
                        <span class="w-6 shrink-0 text-sm font-semibold tabular-nums text-primary">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[15px] leading-7 text-slate-600">{{ $mission }}</span>
                    </li>
                @endforeach
            </ol>
        </div>

    </div>
</section>

{{-- Budaya perusahaan --}}
<section class="bg-gray-50 py-20">
    <div class="mx-auto grid max-w-6xl gap-10 px-6 lg:grid-cols-12 lg:gap-x-16">

        <h2 class="text-3xl font-semibold leading-tight tracking-tight text-primary-dark md:text-4xl lg:col-span-4">
            {{ __('about.vision.culture_label') }}
        </h2>

        <div class="space-y-6 lg:col-span-8">
            @foreach(trans('about.vision.values') as $value)
                <p class="text-[15px] leading-7 text-slate-600">
                    <span class="font-semibold text-primary-dark">{{ $value['title'] }}.</span>
                    {{ $value['text'] }}
                </p>
            @endforeach
        </div>

    </div>
</section>
@endsection
