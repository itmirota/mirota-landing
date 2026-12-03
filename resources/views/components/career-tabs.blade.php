@php
    $tabs = [
        'career.benefit' => __('nav.career_benefit'),
        'career.team'    => __('nav.career_team'),
        'career.jobs'    => __('nav.career_jobs'),
    ];
@endphp

<nav class="border-b border-slate-200 bg-white" aria-label="{{ __('nav.career') }}">
    <div class="mx-auto flex max-w-6xl gap-8 overflow-x-auto px-6 text-sm">
        @foreach($tabs as $route => $label)
            @php
                $active = request()->routeIs($route) || ($route === 'career.jobs' && request()->routeIs('career.job'));
            @endphp
            <a href="{{ route($route) }}"
               @if($active) aria-current="page" @endif
               class="-mb-px whitespace-nowrap border-b-2 py-4 transition-colors
                      {{ $active ? 'border-primary font-semibold text-primary' : 'border-transparent font-medium text-slate-500 hover:text-primary' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</nav>
