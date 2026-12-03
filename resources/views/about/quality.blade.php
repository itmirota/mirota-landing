@extends('layouts.app')
@section('title', __('about.quality.title').' | PT Mirota KSM')

@section('content')
<x-page-header :title="__('about.quality.title')" :subtitle="__('about.quality.subtitle')" />
<x-about-tabs />

{{-- Pernyataan dan komitmen --}}
<section class="bg-white py-20">
    <div class="mx-auto grid max-w-6xl gap-12 px-6 lg:grid-cols-12 lg:gap-x-16">

        <p class="text-xl leading-9 text-slate-700 lg:col-span-7">{{ __('about.quality.statement') }}</p>

        <ul class="space-y-4 lg:col-span-5">
            @foreach(trans('about.quality.commitments') as $commitment)
                <li class="flex gap-3">
                    {{-- Heroicons (outline, 24): check --}}
                    <svg class="mt-1 h-5 w-5 shrink-0 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    <span class="text-[15px] leading-7 text-slate-600">{{ $commitment }}</span>
                </li>
            @endforeach
        </ul>

    </div>
</section>

{{-- Sertifikasi --}}
<section class="bg-gray-50 py-20">
    <div class="mx-auto max-w-6xl px-6">
        <h2 class="text-3xl font-semibold leading-tight tracking-tight text-primary-dark md:text-4xl">
            {{ __('about.quality.cert_title') }}
        </h2>

        <div class="mt-10 border-t border-slate-300">
            @foreach(trans('about.quality.certs') as $cert)
                <div class="grid gap-x-8 gap-y-1 border-b border-slate-200 py-6 md:grid-cols-12 md:items-baseline">
                    <h3 class="text-lg font-semibold text-primary-dark md:col-span-4">{{ $cert['name'] }}</h3>
                    <p class="text-[15px] text-slate-600 md:col-span-5">{{ $cert['scope'] }}</p>
                    <p class="text-sm text-slate-500 md:col-span-3">{{ $cert['number'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
