@extends('layouts.app')
@section('title', $yatra->title.' - '.($site['site_name'] ?? 'Unlimited Yatra'))
@section('description', \Illuminate\Support\Str::limit(strip_tags($yatra->short_description ?: $yatra->description), 160, ''))
@section('image', $yatra->image_url)
@php
    $yatraFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($yatra->faq_list)->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags(\App\Support\RichText::sanitize($faq['answer']))],
        ])->values()->all(),
    ];
    $tripSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'TouristTrip',
        'name' => $yatra->title,
        'description' => \Illuminate\Support\Str::limit(strip_tags($yatra->short_description ?: $yatra->description), 160, ''),
        'url' => url()->current(),
        'image' => $yatra->image_url,
        'touristType' => 'Pilgrimage travellers',
        'itinerary' => [
            '@type' => 'ItemList',
            'itemListElement' => collect($yatra->itinerary_days)->values()->map(fn ($day, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $day['title'] ?? 'Day '.($index + 1),
                'description' => $day['content'] ?? '',
            ])->all(),
        ],
    ];
@endphp
@push('head')
<script type="application/ld+json">@json($tripSchema)</script>
@if ($yatra->faq_list)<script type="application/ld+json">@json($yatraFaqSchema)</script>@endif
@endpush
@push('scripts')
<script>
    (() => {
        const nav = document.querySelector('[data-yatra-section-nav]');
        if (!nav) return;

        const links = Array.from(nav.querySelectorAll('[data-yatra-section-link]'));
        const sections = links
            .map((link) => document.querySelector(link.getAttribute('href')))
            .filter(Boolean);
        let frame = null;

        const updateActiveLink = () => {
            const threshold = nav.getBoundingClientRect().bottom + 16;
            let activeSection = sections[0];

            sections.forEach((section) => {
                if (section.getBoundingClientRect().top <= threshold) activeSection = section;
            });

            links.forEach((link) => {
                const isActive = link.getAttribute('href') === `#${activeSection.id}`;
                link.classList.toggle('border-saffron-600', isActive);
                link.classList.toggle('text-saffron-700', isActive);
                link.classList.toggle('border-transparent', !isActive);
                link.classList.toggle('text-gray-600', !isActive);
                if (isActive) link.setAttribute('aria-current', 'location');
                else link.removeAttribute('aria-current');
            });

            frame = null;
        };

        const scheduleUpdate = () => {
            if (frame === null) frame = window.requestAnimationFrame(updateActiveLink);
        };

        window.addEventListener('scroll', scheduleUpdate, { passive: true });
        window.addEventListener('resize', scheduleUpdate);
        updateActiveLink();

        const popularSwiper = document.querySelector('.popularYatraSwiper');
        if (popularSwiper && typeof window.Swiper === 'function') {
            new Swiper(popularSwiper, {
                slidesPerView: 1.15,
                spaceBetween: 16,
                pagination: { el: '.popularYatraSwiper .swiper-pagination', clickable: true },
                navigation: {
                    nextEl: '.popularYatraSwiper .swiper-button-next',
                    prevEl: '.popularYatraSwiper .swiper-button-prev',
                },
                breakpoints: {
                    640: { slidesPerView: 2 },
                    1024: { slidesPerView: 3 },
                    1280: { slidesPerView: 4 },
                },
            });
        }
    })();
</script>
@endpush
@section('content')
@include('partials.page-hero', ['heroTitle' => $yatra->title, 'heroSub' => $yatra->short_description, 'heroImage' => $yatra->image_url,
    'crumbs' => ['Yatras' => route('yatras.index'), ($yatra->category->name ?? 'Yatra') => $yatra->category ? route('yatras.index', ['category' => $yatra->category->slug]) : null, $yatra->title => null]])
@php
    $hotelTierField = collect(config('admin.resources.yatras.fields'))->firstWhere('type', 'hotel_options');
    $hotelTiers = $hotelTierField['tiers'] ?? [];
    $hotelOptions = $yatra->hotel_options ?? [];
@endphp

{{-- Quick facts --}}
<section class="bg-saffron-50 border-b">
    <div class="max-w-7xl mx-auto px-4 py-5 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
        <div><p class="text-gray-500">Duration</p><p class="font-semibold">⏱ {{ $yatra->duration_label }}</p></div>
        <div><p class="text-gray-500">Destination</p><p class="font-semibold">📍 {{ $yatra->destination }}</p></div>
        <div><p class="text-gray-500">Best time</p><p class="font-semibold">🗓 {{ $yatra->best_time ?: 'All year' }}</p></div>
        <div><p class="text-gray-500">Starting from</p><p class="font-semibold text-saffron-600">{{ $yatra->price ? '₹'.number_format($yatra->price).' / person' : 'On request' }}</p></div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 lg:grid-cols-3 gap-10">
    <div class="lg:col-span-2 min-w-0" x-data="{ lightbox: null }">
        <nav data-yatra-section-nav aria-label="Yatra details sections" class="sticky top-[76px] z-20 -mx-4 border-b border-gray-200 bg-white/95 px-4 backdrop-blur">
            <div class="flex gap-2 overflow-x-auto text-sm font-medium">
                <a href="#overview" data-yatra-section-link aria-current="location" class="shrink-0 border-b-2 border-saffron-600 px-3 py-4 text-saffron-700 hover:border-saffron-600 hover:text-saffron-700">Overview</a>
                <a href="#itinerary" data-yatra-section-link class="shrink-0 border-b-2 border-transparent px-3 py-4 text-gray-600 hover:border-saffron-600 hover:text-saffron-700">Itinerary</a>
                <a href="#hotel-options" data-yatra-section-link class="shrink-0 border-b-2 border-transparent px-3 py-4 text-gray-600 hover:border-saffron-600 hover:text-saffron-700">Hotels</a>
                <a href="#inclusions" data-yatra-section-link class="shrink-0 border-b-2 border-transparent px-3 py-4 text-gray-600 hover:border-saffron-600 hover:text-saffron-700">Inclusions</a>
                @if ($yatra->faq_list)<a href="#yatra-faqs" data-yatra-section-link class="shrink-0 border-b-2 border-transparent px-3 py-4 text-gray-600 hover:border-saffron-600 hover:text-saffron-700">FAQs</a>@endif
                <a href="#gallery" data-yatra-section-link class="shrink-0 border-b-2 border-transparent px-3 py-4 text-gray-600 hover:border-saffron-600 hover:text-saffron-700">Gallery</a>
            </div>
        </nav>

        <section id="overview" class="scroll-mt-36 space-y-8 py-10">
            <div>
                <h2 class="font-display text-3xl text-maroon-800 mb-5">Overview</h2>
                @if ($yatra->description)<div class="prose max-w-none">{!! \App\Support\RichText::sanitize($yatra->description) !!}</div>@endif
            </div>
            @if ($yatra->formatted_highlight_list)
                <div>
                    <h2 class="font-display text-2xl text-maroon-800 mb-4">Yatra Highlights</h2>
                    <ul class="grid sm:grid-cols-2 gap-3">
                        @foreach ($yatra->formatted_highlight_list as $h)<li class="flex gap-2 bg-saffron-50 rounded-xl px-4 py-3"><span class="text-saffron-600">✔</span><div class="prose prose-sm min-w-0 max-w-none text-gray-800 [&_*]:text-gray-800">{!! $h !!}</div></li>@endforeach
                    </ul>
                </div>
            @endif
        </section>

        <section id="itinerary" class="scroll-mt-36 border-t border-gray-200 py-10">
            <h2 class="font-display text-3xl text-maroon-800 mb-6">Day-wise Itinerary</h2>
            <div x-data="{ openDay: 1 }" class="space-y-4">
                @forelse ($yatra->itinerary_days as $day)
                    @php
                        $dayNumber = $loop->iteration;
                        $dayTitle = preg_replace('/^Day\s*\d+\s*[-:–]?\s*/i', '', trim((string) ($day['title'] ?? '')));
                        $dayTitle = $dayTitle ?: \Illuminate\Support\Str::limit(\App\Support\RichText::plainText($day['content'] ?? null), 80, '...');
                    @endphp
                    <article class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                        <h3>
                            <button type="button" @click="openDay = openDay === {{ $dayNumber }} ? 0 : {{ $dayNumber }}"
                                    :aria-expanded="openDay === {{ $dayNumber }}" aria-controls="itinerary-day-{{ $dayNumber }}"
                                    class="flex min-h-20 w-full items-center gap-4 px-5 py-4 text-left hover:bg-orange-50/60">
                                <span class="shrink-0 font-semibold text-saffron-700">Day {{ sprintf('%02d', $dayNumber) }}:</span>
                                <span class="min-w-0 flex-1 font-semibold text-gray-900">{{ $dayTitle ?: 'Yatra schedule' }}</span>
                                <svg class="h-5 w-5 shrink-0 transition-transform" :class="openDay === {{ $dayNumber }} ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 7 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </h3>
                        <div id="itinerary-day-{{ $dayNumber }}" x-show="openDay === {{ $dayNumber }}" x-cloak style="display:none" class="border-t border-orange-100 bg-orange-50/50 px-5 py-6 sm:px-8">
                            @if (!empty($day['content']))<div class="prose prose-sm max-w-none whitespace-pre-line text-gray-600 sm:prose-base">{!! \App\Support\RichText::sanitize($day['content']) !!}</div>@else<p class="text-sm text-gray-500">Details for this day will be shared on enquiry.</p>@endif
                        </div>
                    </article>
                @empty
                    <p class="rounded-xl border border-gray-200 bg-gray-50 px-5 py-4 text-gray-600">Detailed itinerary will be shared on enquiry. Every yatra can be tailored to your group.</p>
                @endforelse
            </div>
        </section>

        <section id="hotel-options" class="scroll-mt-36 border-t border-gray-200 py-10" aria-labelledby="hotel-options-heading">
            <h2 id="hotel-options-heading" class="font-display text-3xl text-maroon-800">Hotel Categories</h2>
            <p class="mt-2 text-sm text-gray-600">Choose a hotel category to view the suggested stays for this yatra.</p>
            <div x-data="{ activeTier: 'luxury' }" class="mt-5">
                <nav aria-label="Hotel accommodation categories" class="flex flex-wrap border-b border-gray-200">
                    @foreach ($hotelTiers as $tier => $label)
                        <button type="button" @click="activeTier = '{{ $tier }}'" :aria-pressed="(activeTier === '{{ $tier }}').toString()"
                                :class="activeTier === '{{ $tier }}' ? 'border-gray-200 border-b-white bg-white text-maroon-800' : 'border-transparent text-gray-500 hover:bg-gray-50 hover:text-gray-800'"
                                class="relative -mb-px rounded-t-lg border px-3 py-2.5 text-sm font-medium sm:px-4">
                            {{ $label }}
                        </button>
                    @endforeach
                </nav>
                <div class="rounded-b-xl border border-t-0 border-gray-200 bg-white px-4 sm:px-5">
                    @foreach ($hotelTiers as $tier => $label)
                        <div x-show="activeTier === '{{ $tier }}'" @unless ($loop->first) style="display:none" @endunless>
                            @if (!empty($hotelOptions[$tier]))
                                <ul class="divide-y divide-gray-200">
                                    @foreach ($hotelOptions[$tier] as $hotel)
                                        <li class="flex gap-3 py-4 text-sm leading-6 text-gray-700">
                                            <svg class="mt-1 h-4 w-4 shrink-0 text-green-600" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                <circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="1.5"/>
                                                <path d="m6.5 10 2.2 2.2 4.8-4.8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span><strong class="font-medium text-gray-800">{{ $hotel['nights'] }} {{ (int) $hotel['nights'] === 1 ? 'Night' : 'Nights' }}</strong> {{ $hotel['description'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="py-5 text-sm text-gray-500">Hotel details for this category are available on request.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="inclusions" class="scroll-mt-36 border-t border-gray-200 py-10">
            <h2 class="font-display text-3xl text-maroon-800 mb-6">Inclusions & Exclusions</h2>
            <div class="grid sm:grid-cols-2 gap-8">
                <div>
                    <h3 class="font-semibold text-green-700 mb-3">Included</h3>
                    <ul class="space-y-3 text-sm">@forelse ($yatra->formatted_inclusion_list as $i)<li class="flex gap-2"><span class="text-green-600">✔</span><div class="prose prose-sm min-w-0 max-w-none text-gray-700 [&_*]:text-gray-700">{!! $i !!}</div></li>@empty<li class="text-gray-500">Details shared on enquiry.</li>@endforelse</ul>
                </div>
                <div>
                    <h3 class="font-semibold text-red-700 mb-3">Not included</h3>
                    <ul class="space-y-3 text-sm">@forelse ($yatra->formatted_exclusion_list as $i)<li class="flex gap-2"><span class="text-red-600">✘</span><div class="prose prose-sm min-w-0 max-w-none text-gray-700 [&_*]:text-gray-700">{!! $i !!}</div></li>@empty<li class="text-gray-500">Details shared on enquiry.</li>@endforelse</ul>
                </div>
            </div>
        </section>

        @if ($yatra->faq_list)
            <section id="yatra-faqs" class="scroll-mt-36 border-t border-gray-200 py-10" aria-labelledby="yatra-faq-heading" x-data="{ openFaq: 1 }">
                <h2 id="yatra-faq-heading" class="font-display text-3xl text-maroon-800">Frequently Asked Questions</h2>
                <div class="mt-4 divide-y divide-gray-200 border-y border-gray-200">
                    @foreach ($yatra->faq_list as $faq)
                        <article class="py-1">
                            <h3>
                                <button type="button" @click="openFaq = openFaq === {{ $loop->iteration }} ? 0 : {{ $loop->iteration }}"
                                        :aria-expanded="openFaq === {{ $loop->iteration }}" aria-controls="yatra-faq-{{ $loop->iteration }}"
                                        class="flex min-h-14 w-full items-center justify-between gap-4 py-3 text-left font-semibold text-gray-800">
                                    <span>{{ $faq['question'] }}</span>
                                    <svg class="h-5 w-5 shrink-0 text-saffron-600 transition-transform" :class="openFaq === {{ $loop->iteration }} ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 7 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                            </h3>
                            <div id="yatra-faq-{{ $loop->iteration }}" x-show="openFaq === {{ $loop->iteration }}" x-cloak style="display:none" class="prose prose-sm max-w-none pb-4 pr-8 text-gray-600">{!! \App\Support\RichText::sanitize($faq['answer']) !!}</div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="gallery" class="scroll-mt-36 border-t border-gray-200 py-10">
            <h2 class="font-display text-3xl text-maroon-800 mb-6">Yatra Gallery</h2>
            @php $imgs = $yatra->gallery_urls ?: [$yatra->image_url]; @endphp
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach ($imgs as $u)
                    <button type="button" @click="lightbox = '{{ $u }}'" aria-label="View {{ $yatra->title }} photo {{ $loop->iteration }}" class="overflow-hidden rounded-xl text-left">
                        <img src="{{ $u }}" alt="{{ $yatra->title }}" loading="lazy" class="aspect-[4/3] w-full object-cover transition hover:scale-105">
                    </button>
                @endforeach
            </div>
        </section>

        @include('partials.reviews', [
            'reviews' => $reviews,
            'reviewCount' => $reviewCount,
            'reviewAverage' => $reviewAverage,
            'reviewAction' => route('reviews.yatras.store', $yatra->slug),
            'reviewSubject' => 'yatra',
        ])

        <div x-show="lightbox" x-cloak style="display:none" @click="lightbox = null" @keydown.escape.window="lightbox = null"
             class="fixed inset-0 z-[60] flex items-center justify-center bg-black/90 p-4"><img :src="lightbox" class="max-h-full max-w-full rounded-lg" alt="{{ $yatra->title }}"></div>
    </div>

    <aside class="min-w-0 lg:sticky lg:top-24 self-start space-y-4">
        <div class="bg-white shadow-xl rounded-2xl p-6 border">
            @if ($yatra->price)<p class="text-sm text-gray-500">Starting from</p><p class="text-3xl font-bold text-saffron-600">₹{{ number_format($yatra->price) }}<span class="text-sm text-gray-500 font-normal"> / person</span></p>@endif
            <h3 class="font-display text-xl text-maroon-800 mt-4 mb-3">Enquire about this yatra</h3>
            @include('partials.enquiry-form', ['yatraOptions' => $yatraOptions, 'yatraId' => $yatra->id, 'sourceForm' => 'Yatra detail enquiry form', 'compactForm' => true])
        </div>
        @if (!empty($site['whatsapp']))
            <a href="https://wa.me/{{ $site['whatsapp'] }}?text={{ urlencode('Namaste, I am interested in: '.$yatra->title) }}" target="_blank" rel="noopener" class="block text-center bg-green-500 hover:bg-green-600 text-white py-3 rounded-xl font-semibold">💬 Chat about this yatra</a>
        @endif
    </aside>
</section>

@if ($related->count())
<section class="bg-gray-50 py-12"><div class="max-w-7xl mx-auto px-4">
    <h2 class="font-display text-2xl text-maroon-800 mb-6">You may also like</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">@foreach ($related as $yatra) @include('partials.yatra-card', ['yatra' => $yatra]) @endforeach</div>
</div></section>
@endif

@if ($popular->count())
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="font-display text-2xl text-maroon-800 mb-6">Popular Yatras</h2>
        <div class="swiper popularYatraSwiper pb-12">
            <div class="swiper-wrapper">
                @foreach ($popular as $yatra)
                    <div class="swiper-slide h-auto">
                        @include('partials.yatra-card', ['yatra' => $yatra])
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev" aria-label="Previous popular yatras"></div>
            <div class="swiper-button-next" aria-label="Next popular yatras"></div>
        </div>
    </div>
</section>
@endif
@endsection
