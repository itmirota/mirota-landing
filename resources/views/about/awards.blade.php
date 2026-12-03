@extends('layouts.app')
@section('title', __('about.awards.title').' | PT Mirota KSM')

@section('content')
<x-page-header :title="__('about.awards.title')" :subtitle="__('about.awards.subtitle')" />
<x-about-tabs />

<section class="bg-white py-20">
    <div class="mx-auto max-w-6xl px-6">
        <ol class="border-t border-slate-300">
            @foreach(trans('about.awards.items') as $award)
                <li class="grid gap-x-8 gap-y-1 border-b border-slate-200 py-6 sm:grid-cols-12 sm:items-baseline">
                    <p class="text-2xl font-semibold text-primary sm:col-span-2">{{ $award['year'] }}</p>
                    <h3 class="text-base font-semibold text-slate-900 sm:col-span-6">{{ $award['name'] }}</h3>
                    <p class="text-sm text-slate-500 sm:col-span-4">{{ $award['giver'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endsection
