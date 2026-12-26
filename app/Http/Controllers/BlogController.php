<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('author')->where('is_active', true);

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim().'%' ;
            $query->where(function ($posts) use ($term) {
                $posts->where('title', 'like', $term)
                    ->orWhere('excerpt', 'like', $term)
                    ->orWhere('body', 'like', $term);
            });
        }
        if ($request->filled('author')) {
            $query->where('author_id', $request->integer('author'));
        }
        if ($request->filled('month')) {
            $month = $request->string('month')->toString();
            if (preg_match('/^\d{4}-\d{2}$/', $month)) {
                [$year, $monthNumber] = explode('-', $month);
                $query->whereYear('published_at', $year)->whereMonth('published_at', $monthNumber);
            }
        }

        return view('blog.index', [
            'posts' => $query->orderByDesc('published_at')->paginate(9)->withQueryString(),
            'authors' => \App\Models\User::whereHas('posts', fn ($posts) => $posts->where('is_active', true))
                ->orderBy('name')->get(),
            'months' => Post::where('is_active', true)
                ->whereNotNull('published_at')
                ->get(['published_at'])
                ->map(fn ($post) => $post->published_at->format('Y-m'))
                ->unique()->sortDesc()->values(),
        ]);
    }

    public function show(string $slug)
    {
        $post = Post::with('author')->where('is_active', true)->where('slug', $slug)->firstOrFail();
        $recent = Post::where('is_active', true)->where('id', '!=', $post->id)->orderByDesc('published_at')->limit(4)->get();
        $popular = \App\Models\Yatra::active()->where('is_featured', true)->limit(3)->get();

        return view('blog.show', compact('post', 'recent', 'popular'));
    }

    public function author(int $id)
    {
        $author = \App\Models\User::findOrFail($id);
        $posts = Post::where('is_active', true)
            ->where('author_id', $author->id)
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('blog.author', compact('author', 'posts'));
    }
}
