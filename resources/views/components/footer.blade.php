@php $l = app()->getLocale(); @endphp

<footer class="bg-primary-dark text-white">
    <div class="mx-auto grid max-w-6xl gap-10 px-6 py-14 sm:grid-cols-2 lg:grid-cols-4">

 

{{-- Brand + sosial media --}}
<div>
    <a href="{{ route('home') }}">
        <img src="{{ asset('images/mirota.png') }}"
             alt="PT Mirota KSM"
             class="h-10 w-auto object-contain">
    </a>

    <p class="mt-4 text-sm text-white/80">
        {{ __('footer.tagline') }}
    </p>

    <div class="mt-5 flex flex-wrap items-center gap-3">

        {{-- Instagram --}}
        @if(filled(config('company.social.instagram')))
            <a href="{{ config('company.social.instagram') }}"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Instagram PT Mirota KSM"
               class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white transition hover:scale-110">

                <svg class="h-6 w-6" viewBox="0 0 24 24"
                     fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="instagram-gradient"
                            x1="3" y1="21" x2="21" y2="3"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FEDA75"/>
                            <stop offset="0.35" stop-color="#FA7E1E"/>
                            <stop offset="0.65" stop-color="#D62976"/>
                            <stop offset="1" stop-color="#4F5BD5"/>
                        </linearGradient>
                    </defs>
                    <rect x="3" y="3" width="18" height="18" rx="5"
                          stroke="url(#instagram-gradient)" stroke-width="2"/>
                    <circle cx="12" cy="12" r="4"
                            stroke="url(#instagram-gradient)" stroke-width="2"/>
                    <circle cx="17.5" cy="6.5" r="1.2"
                            fill="#D62976"/>
                </svg>
            </a>
        @endif

        {{-- TikTok --}}
        @if(filled(config('company.social.tiktok')))
            <a href="{{ config('company.social.tiktok') }}"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="TikTok PT Mirota KSM"
               class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white transition hover:scale-110">

                <svg class="h-6 w-6" viewBox="0 0 24 24"
                     xmlns="http://www.w3.org/2000/svg">
                    <path fill="#25F4EE"
                        d="M15.5 3h-3.2v12.1a2.8 2.8 0 1 1-2.8-2.8c.3 0 .6 0 .9.1V9.1a6 6 0 1 0 5.1 5.9V8.8a8 8 0 0 0 4.5 1.4V7a4.8 4.8 0 0 1-4.5-4z"
                        transform="translate(-0.8 0.3)"/>
                    <path fill="#FE2C55"
                        d="M15.5 3h-3.2v12.1a2.8 2.8 0 1 1-2.8-2.8c.3 0 .6 0 .9.1V9.1a6 6 0 1 0 5.1 5.9V8.8a8 8 0 0 0 4.5 1.4V7a4.8 4.8 0 0 1-4.5-4z"
                        transform="translate(0.5 0.2)"/>
                    <path fill="#111111"
                        d="M15.5 3h-3.2v12.1a2.8 2.8 0 1 1-2.8-2.8c.3 0 .6 0 .9.1V9.1a6 6 0 1 0 5.1 5.9V8.8a8 8 0 0 0 4.5 1.4V7a4.8 4.8 0 0 1-4.5-4z"/>
                </svg>
            </a>
        @endif

        {{-- Shopee --}}
        @if(filled(config('company.social.shopee')))
            <a href="{{ config('company.social.shopee') }}"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Shopee PT Mirota KSM"
               class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white transition hover:scale-110">

            <svg fill="#EE4D2D" role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" svg class="h-6 w-6"><title>Shopee</title>
                <path d="M15.9414 17.9633c.229-1.879-.981-3.077-4.1758-4.0969-1.548-.528-2.277-1.22-2.26-2.1719.065-1.056 1.048-1.825 
                2.352-1.85a5.2898 5.2898 0 0 1 2.8838.89c.116.072.197.06.263-.039.09-.145.315-.494.39-.62.051-.081.061-.187-.068-.281-.185-.1369-.704-.4149-.983-.5319a6.4697 
                6.4697 0 0 0-2.5118-.514c-1.909.008-3.4129 1.215-3.5389 2.826-.082 1.1629.494 2.1078 1.73 2.8278.262.152 1.6799.716 2.2438.892 1.774.552 2.695 1.5419 2.478 
                2.6969-.197 1.047-1.299 1.7239-2.818 1.7439-1.2039-.046-2.2878-.537-3.1278-1.19l-.141-.11c-.104-.08-.218-.075-.287.03-.05.077-.376.547-.458.67-.077.108-.035.168.045.234.35.293.817.613 
                1.134.775a6.7097 6.7097 0 0 0 2.8289.727 4.9048 4.9048 0 0 0 2.0759-.354c1.095-.465 1.8029-1.394 1.9449-2.554zM11.9986 1.4009c-2.068 0-3.7539 1.95-3.8329 4.3899h7.6657c-.08-2.44-1.765-4.3899-3.8328-4.3899zm7.8516 
                22.5981-.08.001-15.7843-.002c-1.074-.04-1.863-.91-1.971-1.991l-.01-.195L1.298 6.2858a.459.459 0 0 1 .45-.494h4.9748C6.8448 2.568 9.1607 0 11.9996 0c2.8388 0 5.1537 2.5689 5.2757 5.7898h4.9678a.459.459 0 0 1 .458.483l-.773 
                15.5883-.007.131c-.094 1.094-.979 1.9769-2.0709 2.0059z"/>
            </svg>
            </a>
        @endif

        {{-- Tokopedia --}}
        @if(filled(config('company.social.tokopedia')))
            <a href="{{ config('company.social.tokopedia') }}"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Tokopedia PT Mirota KSM"
               class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white transition hover:scale-110">

            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024" svg class="h-8 w-8"><title>Tokopedia</title>
                <circle cx="512" cy="512" r="512" style="fill:#42b549"/>
                <path d="M620.4 326.4c-5.6-56.4-51.8-100.3-108-100.3-56.1 0-102.3 43.5-108.7 99.6l29.1 2.3c5.2-40.5 38.6-71.8 
                79.4-71.8 40.8 0 74.6 31.8 78.9 72.8l29.3-2.6zm94.3-6.5c-32 0-63.9-1.7-95.8 1.1l-29.1 2.6c-25.9 2.3-54.3 8.9-77.6 
                20.9-24.8-12.9-50.2-19.8-77.9-22l-29.1-2.3c-32-2.6-63.8-.4-95.8-.4h-17.5v418.3h294.4c80.4 0 146.1-67.7 146.1-150.5V319.9h-17.7zM331.4 
                496.1c0-48.6 38.3-88.1 85.5-88.1s85.5 39.4 85.5 88.1c0 48.6-38.3 88.1-85.5 88.1-47.3 0-85.5-39.5-85.5-88.1zM512 632.9c-12.7-13.9-25.4-27.7-38.1-41.5 
                8-14.2 23.1-21.3 38.1-21.2 15 0 30.1 7 38.1 21.2-12.7 13.8-25.4 27.6-38.1 41.5zm95.1-48.7c-47.2 0-85.5-39.4-85.5-88.1 0-48.6 38.3-88.1 85.5-88.1s85.5 39.4 
                85.5 88.1c0 48.6-38.3 88.1-85.5 88.1zM427.6 441.4c30.5 0 55.2 25.5 55.2 56.8 0 31.4-24.7 56.9-55.2 56.9-30.5 0-55.2-25.5-55.2-56.9 0-10.5 2.8-20.3 7.6-28.7 
                3.9 10 13.5 17.1 24.7 17.1 14.7 0 26.6-12.2 26.6-27.4 0-6.8-2.4-13-6.4-17.8h2.7zm168.8 0c30.5 0 55.2 25.5 55.2 56.8 0 31.4-24.7 56.9-55.2 56.9-30.5 0-55.2-25.5-55.2-56.9 
                0-10.5 2.7-20.3 7.5-28.7 4 10 13.5 17.1 24.7 17.1 14.7 0 26.6-12.2 26.6-27.4 0-6.8-2.4-13-6.4-17.8h2.8z" style="fill:#fff"/>
            </svg>

            </a>
        @endif

    </div>
</div>


        {{-- Perusahaan --}}
        <div>
            <h3 class="mb-4 font-bold text-sky-200">{{ __('footer.company') }}</h3>
            <ul class="space-y-2.5 text-sm text-white/85">
                <li><a href="{{ route('about.history') }}" class="transition hover:text-white hover:underline">{{ __('nav.about') }}</a></li>
                <li><a href="{{ route('about.vision') }}" class="transition hover:text-white hover:underline">{{ __('nav.about_vision') }}</a></li>
                <li><a href="{{ route('about.quality') }}" class="transition hover:text-white hover:underline">{{ __('nav.about_quality') }}</a></li>
                <li><a href="{{ route('career.jobs') }}" class="transition hover:text-white hover:underline">{{ __('nav.career') }}</a></li>
                <li><a href="{{ route('article.index') }}" class="transition hover:text-white hover:underline">{{ __('nav.articles') }}</a></li>
            </ul>
        </div>

        {{-- Layanan --}}
        <div>
            <h3 class="mb-4 font-bold text-sky-200">{{ __('footer.services') }}</h3>
            <ul class="space-y-2.5 text-sm text-white/85">
                <li><a href="{{ route('produk.index') }}" class="transition hover:text-white hover:underline">{{ __('nav.products') }}</a></li>
                <li><a href="{{ route('maklon') }}" class="transition hover:text-white hover:underline">{{ __('nav.maklon') }}</a></li>
                <li><a href="{{ route('visit') }}" class="transition hover:text-white hover:underline">{{ __('nav.visit') }}</a></li>
                <li><a href="{{ route('contact') }}" class="transition hover:text-white hover:underline">{{ __('nav.contact') }}</a></li>
            </ul>
        </div>

        {{-- Kontak --}}
        <div>
            <h3 class="mb-4 font-bold text-sky-200">{{ __('nav.contact') }}</h3>
            <ul class="space-y-2.5 text-sm text-white/85">
                <li>{{ config('company.address') }}</li>
                <li class="flex items-center gap-2.5"><x-lucide name="phone" class="h-4 w-4 shrink-0 text-sky-200" /> {{ config('company.customer_care.phone') }}</li>
                <li class="flex items-center gap-2.5"><x-lucide name="mail" class="h-4 w-4 shrink-0 text-sky-200" /> {{ config('company.customer_care.email') }}</li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/15">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-6 py-5 text-xs text-white/70 sm:flex-row">
            <p>© {{ date('Y') }} PT Mirota KSM. {{ __('footer.rights') }}</p>
            <a href="{{ route('privacy') }}" class="hover:text-white hover:underline">{{ __('footer.privacy') }}</a>
        </div>
    </div>
</footer>