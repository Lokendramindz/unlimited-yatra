@extends('layouts.app')

@section('title', $author->name.' - Author')
@section('description', \Illuminate\Support\Str::limit(strip_tags($author->bio ?: 'Articles by '.$author->name), 160, ''))

@section('content')
@if ($author->cover_image)
    <section class="h-64 bg-cover bg-center md:h-80" style="background-image: linear-gradient(rgba(16,47,59,.25),rgba(16,47,59,.55)),url('{{ str_starts_with($author->cover_image, 'http') ? $author->cover_image : \Illuminate\Support\Facades\Storage::url($author->cover_image) }}')"></section>
@endif
<section class="bg-saffron-50 py-14">
    <div class="mx-auto flex max-w-5xl flex-col items-center gap-6 px-4 text-center sm:flex-row sm:text-left">
        @if ($author->avatar)
            <img src="{{ \Illuminate\Support\Facades\Storage::url($author->avatar) }}" alt="{{ $author->name }}" class="h-32 w-32 rounded-full object-cover shadow">
        @else
            <div class="flex h-32 w-32 items-center justify-center rounded-full bg-saffron-600 text-4xl font-bold text-white">{{ strtoupper(substr($author->name, 0, 1)) }}</div>
        @endif
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-saffron-600">Author profile</p>
            <h1 class="mt-1 font-display text-4xl text-maroon-800">{{ $author->name }}</h1>
            @if ($author->bio)<div class="mt-3 max-w-2xl text-gray-600">{{ $author->bio }}</div>@endif
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-14">
    <h2 class="font-display text-3xl text-maroon-800">Articles by {{ $author->name }}</h2>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @forelse ($posts as $post)
            <article class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="h-52 w-full object-cover">
                <div class="p-5">
                    <p class="text-xs text-gray-500">{{ optional($post->published_at)->format('d M Y') }}</p>
                    <h3 class="mt-2 font-display text-xl text-maroon-800">{{ $post->title }}</h3>
                    <a href="{{ route('blog.show', $post->slug) }}" class="mt-4 inline-block text-sm font-semibold text-saffron-600">Read article →</a>
                </div>
            </article>
        @empty
            <p class="text-gray-500">No published articles yet.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $posts->links() }}</div>
</section>
@endsection
