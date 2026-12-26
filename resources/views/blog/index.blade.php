@extends('layouts.app')
@section('title', 'News & Blog - '.($site['site_name'] ?? 'Unlimited Yatra'))
@section('description', 'Read practical pilgrimage travel guides, yatra planning tips and spiritual stories from Unlimited Yatra.')
@section('image', $posts->first()?->image_url ?? '')
@section('content')
@include('partials.page-hero', ['heroTitle' => 'News & Blog', 'heroSub' => 'Yatra guides, travel tips and spiritual stories.', 'crumbs' => ['Blog' => null]])
<section class="max-w-7xl mx-auto px-4 py-14" x-data="{ view: localStorage.getItem('blog-view') || 'list' }">
    <div class="mb-8 rounded-xl border border-gray-200 bg-white p-4">
        <form method="GET" action="{{ route('blog.index') }}" class="grid gap-3 md:grid-cols-[minmax(0,1fr)_220px_180px_auto] md:items-end">
            <div>
                <label for="blog-search" class="mb-1 block text-sm font-medium text-gray-700">Search</label>
                <input id="blog-search" type="search" name="q" value="{{ request('q') }}" placeholder="Search blogs" class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm focus:border-saffron-500 focus:outline-none">
            </div>
            <div>
                <label for="blog-author" class="mb-1 block text-sm font-medium text-gray-700">Author</label>
                <select id="blog-author" name="author" class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm">
                    <option value="">All authors</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}" @selected((string) request('author') === (string) $author->id)>{{ $author->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="blog-month" class="mb-1 block text-sm font-medium text-gray-700">Month</label>
                <select id="blog-month" name="month" class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm">
                    <option value="">All months</option>
                    @foreach ($months as $month)
                        <option value="{{ $month }}" @selected(request('month') === $month)>{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->format('M Y') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="h-10 rounded-lg bg-saffron-600 px-5 text-sm font-semibold text-white hover:bg-saffron-700">Filter</button>
                <a href="{{ route('blog.index') }}" class="inline-flex h-10 items-center rounded-lg border border-gray-300 px-4 text-sm font-medium text-gray-700">Clear</a>
            </div>
        </form>
    </div>

    <div class="mb-5 flex items-center justify-between">
        <p class="text-sm text-gray-500">{{ $posts->total() }} {{ \Illuminate\Support\Str::plural('post', $posts->total()) }}</p>
        <div class="flex overflow-hidden rounded-lg border border-gray-300">
            <button type="button" @click="view='grid'; localStorage.setItem('blog-view','grid')" :class="view === 'grid' ? 'bg-saffron-600 text-white' : 'bg-white text-gray-600'" class="px-3 py-2 text-sm" aria-label="Grid view">▦ Grid</button>
            <button type="button" @click="view='list'; localStorage.setItem('blog-view','list')" :class="view === 'list' ? 'bg-saffron-600 text-white' : 'bg-white text-gray-600'" class="border-l border-gray-300 px-3 py-2 text-sm" aria-label="List view">☰ List</button>
        </div>
    </div>

    <div x-show="view === 'grid'" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts as $post)
            <article class="overflow-hidden rounded-2xl bg-white shadow-md">
                <a href="{{ route('blog.show', $post->slug) }}" class="block">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" class="h-56 w-full object-cover">
                </a>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-xs text-gray-400">{{ optional($post->published_at)->format('d M Y') }}</p>
                        @if ($post->author)
                            <a href="{{ route('authors.show', $post->author->id) }}" class="flex min-w-0 items-center gap-2 text-sm font-medium text-slate-700 hover:text-saffron-600">
                                @if ($post->author->avatar)
                                    <img src="{{ str_starts_with($post->author->avatar, 'http') ? $post->author->avatar : \Illuminate\Support\Facades\Storage::url($post->author->avatar) }}" alt="" class="h-7 w-7 shrink-0 rounded-full object-cover">
                                @else
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-saffron-100 text-xs font-bold text-saffron-700">{{ strtoupper(substr($post->author->name, 0, 1)) }}</span>
                                @endif
                                <span class="truncate">{{ $post->author->name }}</span>
                            </a>
                        @endif
                    </div>
                    <h2 class="mt-4 font-semibold text-lg"><a href="{{ route('blog.show', $post->slug) }}" class="hover:text-saffron-600">{{ $post->title }}</a></h2>
                    <p class="mt-2 text-sm text-gray-500">{{ \App\Support\RichText::plainText($post->excerpt) }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="mt-4 inline-block text-sm font-semibold text-saffron-600">Read more →</a>
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-xl bg-white p-8 text-center text-gray-500">No blogs match your filters.</p>
        @endforelse
    </div>

    <div x-show="view === 'list'" class="space-y-8">
        @foreach ($posts as $post)
            <article class="group grid overflow-hidden rounded-2xl bg-white md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
                <a href="{{ route('blog.show', $post->slug) }}" class="block overflow-hidden">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" class="h-64 w-full object-cover transition duration-500 group-hover:scale-[1.02] md:h-full md:min-h-72">
                </a>
                <div class="flex min-w-0 flex-col justify-center p-6 md:px-10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="shrink-0 text-sm text-gray-400">{{ optional($post->published_at)->format('d M Y') }}</p>
                    @if ($post->author)
                        <a href="{{ route('authors.show', $post->author->id) }}" class="flex min-w-0 items-center gap-2 text-sm font-medium text-slate-700 hover:text-saffron-600">
                            @if ($post->author->avatar)
                                <img src="{{ str_starts_with($post->author->avatar, 'http') ? $post->author->avatar : \Illuminate\Support\Facades\Storage::url($post->author->avatar) }}" alt="" class="h-8 w-8 shrink-0 rounded-full object-cover">
                            @else
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-saffron-100 text-xs font-bold text-saffron-700">{{ strtoupper(substr($post->author->name, 0, 1)) }}</span>
                            @endif
                            <span class="truncate">{{ $post->author->name }}</span>
                        </a>
                    @endif
                    </div>
                    <h2 class="mt-5 font-semibold text-xl leading-snug md:text-2xl group-hover:text-saffron-600">
                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-gray-500">{{ \App\Support\RichText::plainText($post->excerpt) }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="mt-5 inline-block text-sm font-semibold text-saffron-600">Read more →</a>
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-10">{{ $posts->links() }}</div>
</section>
@endsection
