@props(['products'])

@if($products->isNotEmpty())
<section class="bg-white bg-linear-to-b from-sky/70 to-white py-24">
    <div class="mx-auto max-w-6xl px-6">

        <div class="grid gap-6 lg:grid-cols-12 lg:items-end lg:gap-x-12">
            <div class="overflow-hidden pb-1 lg:col-span-5">
                <h2 class="text-3xl font-semibold leading-tight tracking-tight text-primary-dark md:text-4xl" data-reveal="mask">
                    {{ __('home.products_title') }}
                </h2>
            </div>
            <p class="max-w-md text-[15px] leading-7 text-slate-600 lg:col-span-4 lg:col-start-8" data-reveal style="--d: 160ms">
                {{ __('home.products_text') }}
            </p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($products as $product)
                <div class="h-full [&>a]:h-full" data-reveal="zoom" style="--d: {{ 200 + $loop->index * 130 }}ms">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>

        <a href="{{ route('produk.index') }}"
           class="group mt-12 inline-flex items-center gap-2 text-sm font-semibold text-primary underline decoration-primary/30 underline-offset-4 transition-colors hover:decoration-primary"
           data-reveal style="--d: 300ms">
            {{ __('home.products_all') }}
            <x-icon-arrow class="transition-transform duration-300 group-hover:translate-x-1.5" />
        </a>

    </div>
</section>
@endif
