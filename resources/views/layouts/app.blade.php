<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    @php
        $metaTitle = trim($__env->yieldContent('title')) ?: (($site['site_name'] ?? 'Unlimited Yatra').' - '.($site['tagline'] ?? 'Tailor made Authentic Yatras Since 2006'));
        $metaDescription = trim($__env->yieldContent('description')) ?: 'Tailor made authentic spiritual yatras across India, Nepal and Tibet since 2006.';
        $metaDescription = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', strip_tags($metaDescription)), 160, '');
        $metaImage = trim($__env->yieldContent('image'));
        if ($metaImage !== '' && ! preg_match('~^https?://~i', $metaImage)) {
            $metaImage = asset(ltrim($metaImage, '/'));
        }
        $canonicalUrl = trim($__env->yieldContent('canonical_url')) ?: url()->current();
        $businessSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'TravelAgency',
            'name' => $site['site_name'] ?? 'Unlimited Yatra',
            'url' => url('/'),
            'description' => $site['tagline'] ?? 'Tailor made Authentic Yatras Since 2006',
            'telephone' => $site['phone'] ?? null,
            'email' => $site['email'] ?? null,
            'address' => $site['address'] ?? null,
            'sameAs' => collect(['facebook', 'instagram', 'youtube', 'twitter', 'linkedin', 'pinterest'])
                ->map(fn ($key) => $site[$key] ?? null)
                ->filter(fn ($url) => is_string($url) && filter_var($url, FILTER_VALIDATE_URL))
                ->values()->all(),
        ], fn ($value) => $value !== null && $value !== '');
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if (!empty($site['favicon']))<link rel="icon" href="{{ \Illuminate\Support\Facades\Storage::url($site['favicon']) }}">@endif
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="@yield('robots', 'index,follow')">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $site['site_name'] ?? 'Unlimited Yatra' }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if ($metaImage !== '')<meta property="og:image" content="{{ $metaImage }}">@endif
    <meta name="twitter:card" content="{{ $metaImage !== '' ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    @if ($metaImage !== '')<meta name="twitter:image" content="{{ $metaImage }}">@endif
    <script type="application/ld+json">@json($businessSchema)</script>
    @stack('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css">
    <script src="https://cdn.tailwindcss.com/3.4.17?plugins=typography"></script>
    <script>
        tailwind.config = { theme: { extend: {
            colors: { saffron: { 50:'#fff7ed',100:'#ffedd5',400:'#fb923c',500:'#f97316',600:'#ea580c',700:'#c2410c' }, maroon: { 700:'#7f1d1d', 800:'#601414', 900:'#450a0a' } },
            fontFamily: { sans: ['Poppins','sans-serif'], display: ['"Playfair Display"','serif'] } } } }
    </script>
    <style>
        html { overflow-x:clip; }
        @keyframes marquee { from { transform: translateX(0) } to { transform: translateX(-50%) } }
        .marquee-track { display:flex; width:max-content; animation: marquee 30s linear infinite; }
        .marquee:hover .marquee-track { animation-play-state: paused; }
        .swiper-button-next, .swiper-button-prev { width:42px; height:42px; margin-top:-21px; border:1px solid rgba(23,61,77,.18); border-radius:50%; background:rgba(255,255,255,.96); color:#173d4d; box-shadow:0 5px 16px rgba(9,35,46,.2); transition:background-color .18s ease,border-color .18s ease,color .18s ease,transform .18s ease; }
        .swiper-button-next:after, .swiper-button-prev:after { font-size:14px; font-weight:700; }
        .swiper-button-next:hover, .swiper-button-prev:hover { transform:scale(1.06); border-color:#f05264; background:#f05264; color:#fff; }
        .swiper-button-next:focus-visible, .swiper-button-prev:focus-visible { outline:3px solid rgba(240,82,100,.45); outline-offset:3px; }
        .swiper-button-disabled { opacity:.45; }
        .swiper-pagination-bullet-active { background:#f05264; }
        .site-btn { display:inline-flex; min-height:44px; align-items:center; justify-content:center; gap:.5rem; padding:0 1.25rem; border:1px solid transparent; border-radius:6px; font-size:.875rem; font-weight:600; line-height:1.25; text-align:center; transition:background-color .18s ease,border-color .18s ease,color .18s ease; cursor:pointer; }
        .hero-search-button { height:48px; min-height:48px; padding:0 1rem; border-radius:10px; }
        .site-btn:focus-visible { outline:3px solid rgba(23,61,77,.28); outline-offset:2px; }
        [aria-invalid="true"] { border-color:#dc2626 !important; box-shadow:0 0 0 2px rgba(220,38,38,.12); }
        .site-btn-primary { background:#f05264; border-color:#f05264; color:#fff; }
        .site-btn-primary:hover { background:#d83d50; border-color:#d83d50; }
        .site-btn-secondary { background:#fff; border-color:#173d4d; color:#173d4d; }
        .site-btn-secondary:hover { background:#173d4d; color:#fff; }
        .site-btn-whatsapp { background:#16834a; border-color:#16834a; color:#fff; }
        .site-btn-whatsapp:hover { background:#11683a; border-color:#11683a; }
        .site-btn-facebook { background:#1877f2; border-color:#1877f2; color:#fff; }
        .site-btn-facebook:hover { background:#125fc4; border-color:#125fc4; }
        .site-btn-subscribe { border-top-left-radius:0; border-bottom-left-radius:0; }
        .site-fab { min-height:54px; padding:.25rem .5rem; border-radius:6px; flex-direction:column; gap:.1rem; }
        .site-fab-label { display:block; font-size:10px; line-height:1.1; }
        @media (min-width:768px) {
            .site-fab { width:56px; height:56px; min-height:56px; padding:0; border-radius:9999px; font-size:1.5rem; }
            .site-fab-label { display:none; }
        }
        @media (max-width:639px) {
            .swiper-button-next, .swiper-button-prev { width:36px; height:36px; margin-top:-18px; }
            .swiper-button-next:after, .swiper-button-prev:after { font-size:12px; }
        }
        .has-reveal [data-reveal] { opacity:0; transition:opacity .65s ease,transform .65s cubic-bezier(.2,.7,.2,1); }
        .has-reveal [data-reveal="hero"] { transform:translateY(14px); }
        .has-reveal [data-reveal="slide-left"], .has-reveal [data-reveal="slide-right"] { transform:translateY(14px); }
        .has-reveal [data-reveal="zoom"] { transform:scale(.97); }
        .has-reveal [data-reveal="stagger"] { transform:translateY(18px); }
        .has-reveal [data-reveal].is-revealed { opacity:1; transform:none; }
        .has-reveal .reveal-child { opacity:0; transform:translateY(14px); transition:opacity .5s ease,transform .5s ease; transition-delay:var(--item-delay,0ms); }
        .has-reveal [data-reveal].is-revealed .reveal-child { opacity:1; transform:none; }
        @media (prefers-reduced-motion:reduce) {
            .has-reveal [data-reveal], .has-reveal .reveal-child { opacity:1; transform:none; transition:none; }
            .site-btn { transition:none; }
        }
    </style>
</head>
<body class="font-sans text-gray-800 bg-white antialiased pb-20 md:pb-0">

{{-- Utility bar --}}
<div class="bg-[#173d4d] text-white text-[11px]">
    <div class="max-w-7xl mx-auto pl-4 pr-0 flex min-h-10 items-stretch justify-between gap-3">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-1 py-2">
            @if (!empty($site['phone']))
                <a href="tel:{{ preg_replace('/\s+/', '', $site['phone']) }}" class="inline-flex items-center gap-2 hover:text-white/75">
                    <span aria-hidden="true">☎</span>{{ $site['phone'] }}
                </a>
            @endif
            @if (!empty($site['email']))
                <a href="mailto:{{ $site['email'] }}" class="hidden sm:inline-flex items-center gap-2 hover:text-white/75">
                    <span aria-hidden="true">✉</span>{{ $site['email'] }}
                </a>
            @endif
        </div>
        <div class="flex shrink-0 items-center gap-3 bg-[#f05264] px-4 sm:px-6">
            <span class="hidden md:inline">Follow us on</span>
            @foreach (['facebook' => 'f', 'instagram' => '◎', 'twitter' => 'X', 'youtube' => '▶', 'pinterest' => 'P'] as $key => $mark)
                @if (!empty($site[$key]))
                    <a href="{{ $site[$key] }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($key) }}" title="{{ ucfirst($key) }}" class="flex h-6 min-w-5 items-center justify-center font-semibold hover:text-white/75">{{ $mark }}</a>
                @endif
            @endforeach
            @if (!empty($site['phone']))
                <a href="tel:{{ preg_replace('/\s+/', '', $site['phone']) }}" class="hidden sm:inline font-semibold uppercase">Call us now</a>
            @endif
        </div>
    </div>
</div>

{{-- Main navigation --}}
<header class="sticky top-0 z-40 border-b border-gray-100 bg-white shadow-sm" x-data="{ open:false }">
    <div class="max-w-7xl mx-auto px-4 h-[76px] flex items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 text-maroon-800">
            @if (!empty($site['header_logo']))
                <img src="{{ \Illuminate\Support\Facades\Storage::url($site['header_logo']) }}" alt="{{ $site['site_name'] ?? 'Unlimited Yatra' }}" class="max-h-12 max-w-40 object-contain">
            @else
                <span aria-hidden="true" class="inline-flex h-10 w-10 items-center justify-center bg-[#f05264] text-xs font-bold text-white">UY</span>
                <span class="font-display text-xl font-bold leading-tight sm:text-2xl">{{ $site['site_name'] ?? 'Unlimited Yatra' }}</span>
            @endif
        </a>
        <nav class="hidden lg:flex items-center gap-6 text-[13px] font-semibold uppercase text-gray-700">
            @foreach ($headerMenuItems as $menuItem)
                @if ($menuItem->children->isNotEmpty())
                    <div class="group relative">
                        <a href="{{ $menuItem->url }}" aria-haspopup="true" class="inline-flex items-center gap-1 py-7 transition hover:text-saffron-600">
                            {{ $menuItem->label }}
                            <svg class="h-3.5 w-3.5 shrink-0 transition-transform duration-200 group-hover:rotate-180" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <div data-menu-type="{{ $menuItem->menu_type }}" class="{{ $menuItem->menu_type === 'mega' ? 'w-[min(48rem,calc(100vw-2rem))] grid grid-cols-2 gap-2 p-4 lg:grid-cols-3' : 'min-w-52 py-2' }} invisible absolute left-0 top-full -translate-y-2 border-t-2 border-saffron-500 bg-white opacity-0 shadow-xl transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                            @foreach ($menuItem->children as $child)
                                <a href="{{ $child->url }}" class="{{ $menuItem->menu_type === 'mega' ? 'rounded-lg px-4 py-3 normal-case hover:bg-orange-50 hover:text-saffron-700' : 'block px-5 py-2.5 normal-case hover:bg-orange-50 hover:text-saffron-700' }}">{{ $child->label }}</a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $menuItem->url }}" class="transition hover:text-saffron-600">{{ $menuItem->label }}</a>
                @endif
            @endforeach
            <button type="button" data-open-header-search class="inline-flex h-10 w-10 items-center justify-center rounded-full text-maroon-800 hover:bg-gray-100" aria-label="Open search">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3" stroke="currentColor" stroke-width="1.8"/><path d="m15.5 15.5 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
            <a href="{{ $site['header_cta_link'] ?? route('contact') }}" class="site-btn site-btn-primary text-xs">
                <span aria-hidden="true">✣</span> {{ $site['header_cta_text'] ?? 'Plan your yatra' }}
            </a>
        </nav>
        <div class="flex items-center gap-2 lg:hidden">
            <button type="button" data-open-header-search class="inline-flex h-10 w-10 items-center justify-center border border-gray-200 text-maroon-800" aria-label="Open search">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3" stroke="currentColor" stroke-width="1.8"/><path d="m15.5 15.5 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
            <button type="button" class="inline-flex h-10 w-10 items-center justify-center border border-gray-200 text-2xl text-maroon-800" @click="open = !open" :aria-expanded="open" aria-label="Toggle navigation">☰</button>
        </div>
    </div>
    <nav class="border-t border-gray-100 bg-white px-4 py-4 text-sm lg:hidden" x-show="open" x-cloak style="display:none">
        <div class="mx-auto max-w-7xl space-y-1">
            @foreach ($headerMenuItems as $menuItem)
                <a class="block py-2 font-medium" href="{{ $menuItem->url }}">{{ $menuItem->label }}</a>
                @foreach ($menuItem->children as $child)
                    <a class="block py-1.5 pl-4 text-gray-600" href="{{ $child->url }}">{{ $child->label }}</a>
                @endforeach
            @endforeach
            <a class="site-btn site-btn-primary mt-2" href="{{ $site['header_cta_link'] ?? route('contact') }}">{{ $site['header_cta_text'] ?? 'Plan your yatra' }}</a>
        </div>
    </nav>
</header>

<div id="header-search-overlay" class="fixed inset-0 z-[70] hidden overflow-y-auto bg-[#102f3b]/95 px-4 py-10 text-white">
    <div class="mx-auto max-w-5xl">
        <div class="flex justify-end">
            <button type="button" data-close-header-search class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/30 text-2xl" aria-label="Close search">×</button>
        </div>
        <form action="{{ route('yatras.index') }}" method="GET" class="mt-5 flex overflow-hidden rounded-xl bg-white">
            <label for="header-search" class="sr-only">Search yatras or destinations</label>
            <input id="header-search" type="search" name="q" autofocus placeholder="Search yatras or destinations" class="min-w-0 flex-1 px-5 py-4 text-gray-800 focus:outline-none">
            <button type="submit" class="site-btn site-btn-primary rounded-none px-6">Search</button>
        </form>
        <div class="mt-10">
            <h2 class="font-display text-2xl">Popular destinations</h2>
            <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ($searchDestinations as $destination)
                    <a href="{{ $destination->url }}" class="group relative overflow-hidden rounded-xl aspect-[4/3]">
                        <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent px-3 pb-3 pt-8 font-semibold">{{ $destination->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const overlay = document.getElementById('header-search-overlay');
        if (!overlay) return;
        const open = () => {
            overlay.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            window.setTimeout(() => overlay.querySelector('#header-search')?.focus(), 0);
        };
        const close = () => {
            overlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        };
        document.querySelectorAll('[data-open-header-search]').forEach((button) => button.addEventListener('click', open));
        overlay.querySelector('[data-close-header-search]')?.addEventListener('click', close);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !overlay.classList.contains('hidden')) close();
        });
    })();
</script>
@endpush

@if (session('success'))
    <div class="bg-green-600 text-white text-center py-3 text-sm">{{ session('success') }}</div>
@endif

<main>@yield('content')</main>
@include('partials.yatra-enquiry-modal')

{{-- Newsletter --}}
<section class="border-t-4 border-[#f05264] bg-[#173d4d] text-white">
    <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-5 px-4 py-9 md:flex-row md:items-center">
        <div>
            <h3 class="font-display text-2xl">Subscribe to our newsletter</h3>
            <p class="mt-1 text-sm text-slate-300">Yatra dates, offers and spiritual travel stories in your inbox.</p>
        </div>
        <form action="{{ route('subscribe') }}" method="POST" class="flex w-full max-w-md rounded-md bg-white p-1 shadow-lg md:w-auto">
            @csrf
            <input type="hidden" name="source_form" value="Footer newsletter form">
            <input type="email" name="email" required placeholder="Your email address" class="min-w-0 flex-1 rounded-l px-4 py-3 text-gray-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#f05264] md:w-72">
            <button class="site-btn site-btn-primary site-btn-subscribe">Subscribe</button>
        </form>
    </div>
    @if ($errors->has('email'))
        <div class="mx-auto max-w-7xl px-4 pb-4" data-validation-summary>
            <p class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ $errors->first('email') }}</p>
        </div>
    @endif
</section>

{{-- Footer --}}
<footer class="border-t-4 border-[#f05264] bg-[#102f3b] text-sm text-slate-200">
    <div class="mx-auto grid max-w-7xl grid-cols-2 gap-x-6 gap-y-8 px-4 py-10 sm:grid-cols-3 sm:gap-x-10 sm:py-12 xl:grid-cols-5">
        <div class="col-span-2 min-w-0 xl:col-span-1">
            <h4 class="mb-4 flex items-center gap-3 font-display text-xl text-white">
                @if (!empty($site['footer_logo']))
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($site['footer_logo']) }}" alt="{{ $site['site_name'] ?? 'Unlimited Yatra' }}" class="max-h-12 max-w-48 object-contain">
                @else
                    <span aria-hidden="true" class="inline-flex h-10 w-10 items-center justify-center rounded bg-[#f05264] text-xs font-bold font-sans">UY</span>{{ $site['site_name'] ?? 'Unlimited Yatra' }}
                @endif
            </h4>
            <div class="prose prose-invert prose-sm max-w-xs text-slate-300 [&_*]:text-slate-300">{!! \App\Support\RichText::sanitize($site['footer_description'] ?? ($site['tagline'] ?? '')) !!}</div>
            <div class="mt-5 flex flex-wrap gap-2">
                @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'twitter' => 'X', 'linkedin' => 'LinkedIn', 'pinterest' => 'Pinterest', 'whatsapp' => 'WhatsApp'] as $k => $label)
                    @if (!empty($site[$k]))
                        <a href="{{ $k === 'whatsapp' ? 'https://wa.me/' . preg_replace('/\D+/', '', $site[$k]) : $site[$k] }}" target="_blank" rel="noopener" aria-label="{{ $label }}" title="{{ $label }}" class="inline-flex h-10 w-10 items-center justify-center rounded border border-white/15 text-slate-200 transition hover:border-[#f05264] hover:bg-white/10 hover:text-white">
                            @if ($k === 'facebook')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.4 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13H10v8h3.4Z"/></svg>
                            @elseif ($k === 'instagram')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor" stroke="none"/></svg>
                            @elseif ($k === 'twitter')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3L12 14.6 5.5 22H2.4l7.3-8.4L1.9 2h6.5l4.5 6.9L18.9 2Zm-1.1 18h1.7L7.3 3.9H5.5L17.8 20Z"/></svg>
                            @elseif ($k === 'linkedin')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.45 2H3.55C2.69 2 2 2.68 2 3.52v16.96c0 .84.69 1.52 1.55 1.52h16.9c.86 0 1.55-.68 1.55-1.52V3.52c0-.84-.69-1.52-1.55-1.52ZM8.1 18.7H5.15V9.2H8.1v9.5ZM6.63 7.9a1.71 1.71 0 1 1 0-3.42 1.71 1.71 0 0 1 0 3.42Zm12.07 10.8h-2.94v-4.62c0-1.1-.02-2.52-1.54-2.52-1.54 0-1.78 1.2-1.78 2.44v4.7H9.5V9.2h2.82v1.3h.04c.39-.75 1.35-1.54 2.78-1.54 2.98 0 3.56 1.96 3.56 4.5v5.24Z"/></svg>
                            @elseif ($k === 'pinterest')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-3.65 19.31c-.02-.78 0-1.72.19-2.57l1.37-5.8s-.34-.68-.34-1.68c0-1.57.91-2.75 2.04-2.75.96 0 1.42.72 1.42 1.58 0 .97-.62 2.41-.94 3.75-.27 1.12.56 2.03 1.66 2.03 1.99 0 3.33-2.56 3.33-5.59 0-2.3-1.55-4.03-4.36-4.03-3.18 0-5.15 2.37-5.15 5.02 0 .91.27 1.55.69 2.05.2.23.23.33.16.6l-.22.9c-.07.28-.29.38-.54.28-1.51-.62-2.21-2.28-2.21-4.15 0-3.08 2.59-6.78 7.73-6.78 4.13 0 6.84 2.99 6.84 6.2 0 4.25-2.36 7.42-5.83 7.42-1.17 0-2.27-.63-2.65-1.34l-.75 3c-.23.87-.68 1.75-1.09 2.43A10 10 0 1 0 12 2Z"/></svg>
                            @elseif ($k === 'whatsapp')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.4L3 20l.9-4.7a8.5 8.5 0 1 1 16.6-3.6Z"/><path d="M8.5 8.5c.3-.7.6-.7.9-.7h.5c.2 0 .4.1.5.4l.7 1.7c.1.2.1.4-.1.6l-.5.6c-.2.2-.2.4-.1.6.6 1 1.4 1.8 2.5 2.3.2.1.4.1.6-.1l.7-.8c.2-.2.4-.3.7-.2l1.6.8c.3.1.4.3.4.5 0 .5-.3 1.2-.8 1.5-.5.4-1.2.6-2 .4-1.1-.2-2.5-.8-3.9-2.1-1.1-1-2-2.3-2.3-3.3-.3-.9-.1-1.7.3-2.2Z"/></svg>
                            @else
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.6 3.6 12 3.6 12 3.6s-7.6 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.8.5 9.4.5 9.4.5s7.6 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.3 3.6-6.3 3.6Z"/></svg>
                            @endif
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
        @foreach ($footerMenuItems->groupBy('footer_column') as $columnLabel => $columnItems)
            <div class="min-w-0">
                <h4 class="mb-4 flex items-center gap-3 font-semibold text-white"><span aria-hidden="true" class="h-5 w-1 bg-[#f05264]"></span>{{ $columnLabel ?: 'Explore' }}</h4>
                <ul class="space-y-2.5 text-slate-300">
                    @foreach ($columnItems as $menuItem)
                        <li><a href="{{ $menuItem->url }}" class="transition hover:text-amber-300">{{ $menuItem->label }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
        <div class="col-span-2 min-w-0 sm:col-span-1">
            <h4 class="mb-4 flex items-center gap-3 font-semibold text-white"><span aria-hidden="true" class="h-5 w-1 bg-[#f05264]"></span>Get in touch</h4>
            <div class="space-y-3 text-slate-300">
                @if (!empty($site['address']))<p class="flex gap-3"><span class="text-amber-300" aria-hidden="true">⌖</span><span>{{ $site['address'] }}</span></p>@endif
                @if (!empty($site['phone']))<a class="flex gap-3 transition hover:text-amber-300" href="tel:{{ preg_replace('/\s+/', '', $site['phone']) }}"><span class="text-amber-300" aria-hidden="true">☎</span>{{ $site['phone'] }}</a>@endif
                @if (!empty($site['email']))<a class="flex gap-3 transition hover:text-amber-300" href="mailto:{{ $site['email'] }}"><span class="text-amber-300" aria-hidden="true">✉</span>{{ $site['email'] }}</a>@endif
            </div>
        </div>
    </div>
    <div class="border-t border-white/10 bg-black/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-4 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
            <p>{{ $site['footer_copyright'] ?? ('© '.date('Y').' '.($site['site_name'] ?? 'Unlimited Yatra').'. All rights reserved.') }}</p>
        </div>
    </div>
</footer>

{{-- Floating action buttons on every page: WhatsApp / Call / Enquiry --}}
<div class="fixed inset-x-0 bottom-0 z-50 grid grid-cols-3 gap-2 border-t border-slate-200 bg-white/95 p-2 shadow-[0_-4px_18px_rgba(15,23,42,.1)] backdrop-blur md:inset-x-auto md:bottom-5 md:right-4 md:flex md:flex-col md:gap-3 md:border-0 md:bg-transparent md:p-0 md:shadow-none">
    @if (!empty($site['whatsapp']))
        <a href="https://wa.me/{{ $site['whatsapp'] }}?text={{ urlencode('Namaste, I want to know about yatra packages.') }}" target="_blank" rel="noopener"
           class="site-btn site-btn-whatsapp site-fab shadow-sm" title="WhatsApp us"><span aria-hidden="true">💬</span><span class="site-fab-label">WhatsApp</span></a>
    @endif
    <a href="tel:{{ preg_replace('/\s+/', '', $site['phone'] ?? '') }}" class="site-btn site-btn-secondary site-fab shadow-sm" title="Call us"><span aria-hidden="true">☎</span><span class="site-fab-label">Call</span></a>
    <a href="{{ route('contact') }}" class="site-btn site-btn-primary site-fab shadow-sm" title="Send an enquiry"><span aria-hidden="true">✉</span><span class="site-fab-label">Enquire</span></a>
</div>

@if (($site['popup_enabled'] ?? '1') === '1' && ! session('popup_subscribed'))
    @php
        $popupImage = $site['popup_image'] ?? null;
        $popupImageUrl = $popupImage
            ? (str_starts_with($popupImage, 'http') ? $popupImage : \Illuminate\Support\Facades\Storage::url($popupImage))
            : asset('images/pilgrimage-popup.svg');
    @endphp
    <dialog id="site-intent-popup" aria-labelledby="site-intent-popup-title" class="fixed inset-0 m-0 h-dvh max-h-none w-screen max-w-none overflow-y-auto bg-transparent p-4 text-gray-800 backdrop:bg-slate-950/45 backdrop:backdrop-blur-sm">
        <div class="relative flex min-h-full justify-center py-4">
            <img src="{{ $popupImageUrl }}" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-10 blur-sm">
            <div class="relative z-10 my-auto w-full max-w-[30rem] rounded-[2rem] bg-white p-6 shadow-[0_24px_70px_rgba(15,23,42,.24)] sm:p-8">
                <button type="button" data-popup-close aria-label="Close popup" class="absolute right-5 top-5 flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-2xl leading-none text-slate-600 transition hover:bg-slate-200 hover:text-slate-900">&times;</button>
                <p class="mb-7 inline-flex rounded-full bg-[#173d4d] px-4 py-2 text-xs font-bold uppercase tracking-wide text-white shadow-md">Personalized consultation</p>
                <h2 id="site-intent-popup-title" class="pr-2 font-display text-[2.5rem] leading-[1.05] text-maroon-800">{{ $site['popup_title'] ?? 'Get your dream trip planned by experts' }}</h2>
                <div class="prose prose-sm mt-6 max-w-none text-gray-600 sm:text-base">{!! \App\Support\RichText::sanitize($site['popup_message'] ?? 'Receive a personalized travel itinerary and a consultation with our travel advisors.') !!}</div>
                <form id="site-intent-popup-form" action="{{ route('subscribe') }}" method="POST" class="mt-6 space-y-5" data-ajax-form data-ajax-popup>
                    @csrf
                    <input type="hidden" name="source_form" value="Entry/exit popup newsletter form">
                    @if ($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert" data-validation-summary>
                            <p class="font-semibold">Please correct the following:</p>
                            <ul class="mt-1 list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif
                    <div>
                        <label for="site-intent-popup-name" class="sr-only">Your full name</label>
                        <input id="site-intent-popup-name" type="text" name="name" required minlength="2" maxlength="120" autocomplete="name" value="{{ old('name') }}" placeholder="Enter your full name" class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#f05264] focus:outline-none focus:ring-2 focus:ring-[#f05264]/20">
                        @error('name')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="site-intent-popup-email" class="sr-only">Your email address</label>
                        <input id="site-intent-popup-email" type="email" name="email" required maxlength="150" autocomplete="email" value="{{ old('email') }}" placeholder="Enter your email address" class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#f05264] focus:outline-none focus:ring-2 focus:ring-[#f05264]/20">
                        @error('email')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <div class="relative z-20 flex rounded-2xl border border-slate-200 bg-white focus-within:border-[#f05264] focus-within:ring-2 focus-within:ring-[#f05264]/20">
                            @include('partials.phone-country-select', ['phoneSelectId' => 'site-intent-popup-country-code', 'phoneSelectClass' => 'shrink-0 border-0 border-r border-slate-200 bg-slate-50 px-2 text-sm text-slate-700 outline-none'])
                            <label for="site-intent-popup-phone" class="sr-only">Your phone number</label>
                            <input id="site-intent-popup-phone" type="tel" name="phone" required minlength="7" maxlength="30" inputmode="numeric" autocomplete="tel-national" value="{{ old('phone') }}" placeholder="Enter your phone number" class="min-w-0 flex-1 px-3 py-4 text-sm text-gray-800 placeholder:text-gray-400 focus:outline-none">
                        </div>
                        @error('phone')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="site-btn site-btn-primary w-full rounded-2xl py-5 text-base font-bold shadow-lg">{{ $site['popup_button_text'] ?? 'SUBMIT' }}</button>
                </form>
                <p class="mt-5 flex flex-wrap items-center gap-1 text-[11px] leading-relaxed text-gray-600">
                    <span aria-hidden="true">💎</span>
                    <span>{{ $site['popup_trust_message'] ?? 'Premium Travel Experiences Guaranteed!' }}</span>
                    <a href="{{ $site['popup_privacy_link'] ?? '/page/privacy-policy' }}" class="underline decoration-[#f05264] underline-offset-2 hover:text-[#173d4d]">{{ $site['popup_privacy_label'] ?? 'Privacy policy' }}</a>
                </p>
            </div>
        </div>
    </dialog>
@endif

<script src="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
@stack('scripts')
<script>
    (() => {
        const timeZoneCountryMap = {
            'Asia/Kolkata': 'IN', 'Asia/Calcutta': 'IN', 'Asia/Kathmandu': 'NP',
            'Asia/Dubai': 'AE', 'Asia/Riyadh': 'SA', 'Asia/Doha': 'QA',
            'Asia/Muscat': 'OM', 'Asia/Kuwait': 'KW', 'Asia/Bahrain': 'BH',
            'Asia/Dhaka': 'BD', 'Asia/Colombo': 'LK', 'Asia/Kuala_Lumpur': 'MY',
            'Asia/Singapore': 'SG', 'Asia/Bangkok': 'TH', 'Asia/Jakarta': 'ID',
            'Asia/Manila': 'PH', 'Asia/Ho_Chi_Minh': 'VN', 'Asia/Tokyo': 'JP',
            'Asia/Seoul': 'KR', 'Asia/Shanghai': 'CN', 'Asia/Hong_Kong': 'CN',
            'America/New_York': 'US', 'America/Chicago': 'US', 'America/Denver': 'US',
            'America/Los_Angeles': 'US', 'America/Phoenix': 'US', 'America/Toronto': 'CA',
            'America/Vancouver': 'CA', 'Europe/London': 'GB', 'Europe/Paris': 'FR',
            'Europe/Berlin': 'DE', 'Europe/Rome': 'IT', 'Europe/Madrid': 'ES',
            'Europe/Amsterdam': 'NL', 'Europe/Zurich': 'CH', 'Africa/Johannesburg': 'ZA',
            'Australia/Sydney': 'AU', 'Australia/Melbourne': 'AU', 'Pacific/Auckland': 'NZ'
        };

        const setPickerValue = (picker, option) => {
            if (!option) return;
            picker.querySelector('input[name="country_code"]').value = option.dataset.dialCode;
            const flagImage = option.querySelector('img');
            if (flagImage) picker.querySelector('[data-phone-flag]').src = flagImage.src;
            picker.querySelector('[data-phone-code]').textContent = '+' + option.dataset.dialCode;
            picker.querySelector('[data-phone-menu]').classList.add('hidden');
            picker.querySelector('[data-phone-menu]').style.display = 'none';
            picker.querySelector('[data-phone-country-button]').setAttribute('aria-expanded', 'false');
        };

        document.querySelectorAll('[data-phone-country-picker]').forEach((picker) => {
            const button = picker.querySelector('[data-phone-country-button]');
            const menu = picker.querySelector('[data-phone-menu]');

            button.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                const isOpen = menu.style.display === 'block';
                document.querySelectorAll('[data-phone-menu]').forEach((otherMenu) => {
                    otherMenu.classList.add('hidden');
                    otherMenu.style.display = 'none';
                });
                document.querySelectorAll('[data-phone-country-button]').forEach((otherButton) => otherButton.setAttribute('aria-expanded', 'false'));
                if (isOpen) {
                    menu.classList.add('hidden');
                    menu.style.display = 'none';
                    button.setAttribute('aria-expanded', 'false');
                } else {
                    menu.classList.remove('hidden');
                    menu.style.display = 'block';
                    button.setAttribute('aria-expanded', 'true');
                }
            });

            menu.querySelectorAll('[role="option"]').forEach((option) => {
                option.addEventListener('click', (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    setPickerValue(picker, option);
                });
            });

            const searchInput = menu.querySelector('[data-country-search]');
            searchInput?.addEventListener('click', (event) => event.stopPropagation());
            searchInput?.addEventListener('mousedown', (event) => event.stopPropagation());
            searchInput?.addEventListener('input', () => {
                const term = searchInput.value.trim().toLowerCase();
                menu.querySelectorAll('[role="option"]').forEach((option) => {
                    const text = option.textContent.toLowerCase();
                    option.style.display = !term || text.includes(term) ? '' : 'none';
                });
            });
            if (picker.dataset.preserveSelection !== 'true') {
                const timeZone = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
                let country = timeZoneCountryMap[timeZone] || '';

                if (!country) {
                    const locales = navigator.languages?.length ? navigator.languages : [navigator.language];
                    for (const locale of locales) {
                        try {
                            country = Intl.Locale ? new Intl.Locale(locale).region : '';
                        } catch (error) {}
                        if (!country) {
                            country = (String(locale).match(/[-_]([A-Z]{2})(?:[-_]|$)/i)?.[1] || '').toUpperCase();
                        }
                        if (country) break;
                    }
                }

                const option = menu.querySelector(`[data-country="${country || 'IN'}"]`)
                    || menu.querySelector('[data-country="IN"]');
                setPickerValue(picker, option);
            } else {
                const hiddenCode = picker.querySelector('input[name="country_code"]').value;
                const option = menu.querySelector(`[data-dial-code="${hiddenCode}"]`);
                setPickerValue(picker, option);
            }
        });

        document.addEventListener('click', (event) => {
            if (event.target.closest('[data-phone-country-picker]')) return;
            document.querySelectorAll('[data-phone-country-picker]').forEach((picker) => {
                picker.querySelector('[data-phone-menu]')?.classList.add('hidden');
                if (picker.querySelector('[data-phone-menu]')) {
                    picker.querySelector('[data-phone-menu]').style.display = 'none';
                }
                picker.querySelector('[data-phone-country-button]')?.setAttribute('aria-expanded', 'false');
            });
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                document.querySelectorAll('[data-phone-menu]').forEach((menu) => {
                    menu.classList.add('hidden');
                    menu.style.display = 'none';
                });
            }
        });
    })();

    window.__validationErrors = @json($errors->messages());
</script>
<script>
    (() => {
        const errorMessages = window.__validationErrors || {};
        const errorKeys = Object.keys(errorMessages);
        if (!errorKeys.length) return;

        const key = errorKeys.find((name) => document.querySelector(`[name="${CSS.escape(name)}"]`))
            || errorKeys[0];
        const field = document.querySelector(`[name="${CSS.escape(key)}"]`);
        const target = field?.closest('form')?.querySelector('[data-validation-summary]')
            || field
            || document.querySelector('[data-validation-summary]');

        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        if (field) {
            window.setTimeout(() => field.focus({ preventScroll: true }), 350);
            field.setAttribute('aria-invalid', 'true');
        }

        const popup = document.getElementById('site-intent-popup');
        const submittedFromPopup = @json(old('source_form') === 'Entry/exit popup newsletter form');
        if (submittedFromPopup && popup && !popup.open && typeof popup.showModal === 'function') {
            popup.showModal();
        }
    })();

    (() => {
        document.querySelectorAll('[data-ajax-form]').forEach((form) => {
            form.querySelectorAll('input, select, textarea').forEach((field) => {
                field.addEventListener('input', () => {
                    if (field.checkValidity()) {
                        field.removeAttribute('aria-invalid');
                    }
                    if (form.querySelectorAll('[aria-invalid="true"]').length === 0) {
                        form.querySelector('[data-validation-summary]')?.remove();
                    }
                });
                field.addEventListener('change', () => {
                    if (field.checkValidity()) {
                        field.removeAttribute('aria-invalid');
                    }
                });
            });

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (!form.checkValidity()) {
                    form.querySelectorAll('[aria-invalid="true"]').forEach((field) => field.removeAttribute('aria-invalid'));
                    form.querySelectorAll('input, select, textarea').forEach((field) => {
                        if (!field.checkValidity()) field.setAttribute('aria-invalid', 'true');
                    });
                    form.reportValidity();
                    return;
                }

                const submitButton = form.querySelector('[type="submit"]');
                if (submitButton?.disabled || form.dataset.submitting === 'true') return;
                form.dataset.submitting = 'true';
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.setAttribute('aria-busy', 'true');
                    submitButton.dataset.originalLabel = submitButton.textContent;
                    submitButton.innerHTML = '<span class="mr-2 inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white align-middle"></span>Sending...';
                }

                const token = form.querySelector('input[name="_token"]')?.value;
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            ...(token ? {'X-CSRF-TOKEN': token} : {}),
                        },
                        body: new FormData(form),
                        credentials: 'same-origin',
                    });
                    const payload = await response.json().catch(() => ({
                        message: 'Unable to submit the form right now. Please try again.',
                        errors: null,
                    }));

                    if (!response.ok) {
                        const messages = payload.errors
                            ? Object.values(payload.errors).flat()
                            : [payload.message || 'Please check the form and try again.'];
                        let summary = form.querySelector('[data-validation-summary]');
                        if (!summary) {
                            summary = document.createElement('div');
                            summary.setAttribute('data-validation-summary', '');
                            summary.setAttribute('role', 'alert');
                            summary.className = 'rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700';
                            form.prepend(summary);
                        }
                        summary.innerHTML = '<p class="font-semibold">Please correct the following:</p><ul class="mt-1 list-disc pl-5">'
                            + messages.map((message) => `<li>${message.replace(/[&<>"']/g, (char) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]))}</li>`).join('')
                            + '</ul>';
                        const firstErrorKey = payload.errors ? Object.keys(payload.errors)[0] : null;
                        const field = firstErrorKey ? form.querySelector(`[name="${CSS.escape(firstErrorKey)}"]`) : null;
                        if (payload.errors) {
                            Object.keys(payload.errors).forEach((name) => {
                                form.querySelector(`[name="${CSS.escape(name)}"]`)?.setAttribute('aria-invalid', 'true');
                            });
                        }
                        summary.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        if (field) {
                            window.setTimeout(() => field.focus({ preventScroll: true }), 350);
                            field.setAttribute('aria-invalid', 'true');
                        }
                        form.dataset.submitting = 'false';
                        if (submitButton) {
                            submitButton.disabled = false;
                            submitButton.removeAttribute('aria-busy');
                            submitButton.textContent = submitButton.dataset.originalLabel || 'Submit';
                        }
                        return;
                    }

                    form.reset();
                    const toast = document.createElement('div');
                    toast.setAttribute('role', 'status');
                    toast.className = 'fixed left-1/2 top-5 z-[100] max-w-[calc(100%-2rem)] -translate-x-1/2 rounded-lg bg-green-600 px-5 py-3 text-center text-sm font-medium text-white shadow-xl';
                    toast.textContent = payload.message || 'Submitted successfully.';
                    document.body.appendChild(toast);
                    form.querySelectorAll('[aria-invalid="true"]').forEach((field) => field.removeAttribute('aria-invalid'));
                    form.querySelector('[data-validation-summary]')?.remove();
                    window.setTimeout(() => toast.remove(), 4000);
                    if (submitButton) {
                        submitButton.disabled = true;
                        submitButton.innerHTML = '<span class="mr-2 inline-block h-4 w-4 rounded-full border-2 border-white/40 border-t-white align-middle"></span>Submitted!';
                    }

                    if (form.hasAttribute('data-ajax-popup')) {
                        document.querySelector('[data-popup-close]')?.click();
                    } else {
                        form.closest('[x-data]')?.querySelector('[aria-label="Close enquiry form"]')?.click();
                    }
                    window.setTimeout(() => {
                        form.dataset.submitting = 'false';
                        if (submitButton) {
                            submitButton.disabled = false;
                            submitButton.removeAttribute('aria-busy');
                            submitButton.textContent = submitButton.dataset.originalLabel || 'Submit';
                        }
                    }, 1200);
                } catch (error) {
                    form.dataset.submitting = 'false';
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.removeAttribute('aria-busy');
                        submitButton.textContent = submitButton.dataset.originalLabel || 'Submit';
                    }
                    let summary = form.querySelector('[data-validation-summary]');
                    if (!summary) {
                        summary = document.createElement('div');
                        summary.setAttribute('data-validation-summary', '');
                        summary.setAttribute('role', 'alert');
                        summary.className = 'rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700';
                        form.prepend(summary);
                    }
                    summary.textContent = 'Unable to submit the form right now. Please try again.';
                    summary.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        });
    })();

    (() => {
        const sections = document.querySelectorAll('[data-reveal]');
        if (!sections.length) return;

        const revealAll = () => sections.forEach((section) => section.classList.add('is-revealed'));
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            revealAll();
            return;
        }

        document.documentElement.classList.add('has-reveal');
        sections.forEach((section) => {
            section.querySelectorAll('.swiper-slide, .grid > *').forEach((child, index) => {
                child.classList.add('reveal-child');
                child.style.setProperty('--item-delay', `${Math.min(index * 65, 325)}ms`);
            });
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.12 });
        sections.forEach((section) => observer.observe(section));
    })();
</script>
@if (($site['popup_enabled'] ?? '1') === '1' && ! session('popup_subscribed'))
<script>
    (() => {
        const popup = document.getElementById('site-intent-popup');
        if (!popup || !('showModal' in popup)) return;

        const storageKey = 'unlimited-yatra-intent-popup-shown';
        const trigger = @json($site['popup_trigger'] ?? 'both');
        const delay = Number(@json($site['popup_delay_seconds'] ?? '5'));
        const hasBeenShown = () => sessionStorage.getItem(storageKey) === '1';

        const openPopup = () => {
            if (hasBeenShown()) return;
            sessionStorage.setItem(storageKey, '1');
            popup.showModal();
        };

        popup.querySelector('[data-popup-close]').addEventListener('click', () => popup.close());
        popup.addEventListener('click', (event) => {
            if (event.target === popup) popup.close();
        });
        popup.querySelector('#site-intent-popup-form').addEventListener('submit', () => {
            sessionStorage.removeItem(storageKey);
        });

        if (trigger !== 'exit') window.setTimeout(openPopup, Math.max(1, delay) * 1000);
        if (trigger !== 'entry') {
            document.addEventListener('mouseout', (event) => {
                if (event.clientY <= 0 && event.relatedTarget === null) openPopup();
            });
        }
    })();
</script>
@endif
@if (session('popup_subscribed'))
<script>sessionStorage.setItem('unlimited-yatra-intent-popup-shown', '1');</script>
@endif
</body>
</html>
