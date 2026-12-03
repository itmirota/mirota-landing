<section class="bg-white py-24">
    <div class="mx-auto max-w-6xl px-6 lg:grid lg:grid-cols-12 lg:gap-x-12">

        <div class="lg:col-span-4">
            <div class="overflow-hidden pb-1">
                <h2 class="text-3xl font-semibold leading-tight tracking-tight text-primary-dark md:text-4xl" data-reveal="mask">
                    {{ __('home.why_title') }}
                </h2>
            </div>
            <p class="mt-5 max-w-md text-[15px] leading-7 text-slate-600" data-reveal style="--d: 160ms">
                {{ __('home.why_text') }}
            </p>
        </div>

        <dl class="mt-14 border-b border-slate-200 lg:col-span-7 lg:col-start-6 lg:mt-0">
            @foreach(trans('home.features') as $feature)
                <div class="group relative grid gap-x-8 gap-y-2 py-7 sm:grid-cols-5"
                     data-reveal="left" style="--d: {{ $loop->index * 110 }}ms">
                    <span class="reveal-line absolute inset-x-0 top-0 h-px bg-slate-200 transition-colors duration-300 group-hover:bg-primary" aria-hidden="true"></span>
                    <dt class="text-base font-semibold text-slate-900 transition duration-300 group-hover:translate-x-2 group-hover:text-primary sm:col-span-2">{{ $feature['title'] }}</dt>
                    <dd class="text-[15px] leading-7 text-slate-600 transition-colors duration-300 group-hover:text-slate-800 sm:col-span-3">{{ $feature['text'] }}</dd>
                </div>
            @endforeach
        </dl>

    </div>
</section>
