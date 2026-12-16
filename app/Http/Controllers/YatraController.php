<?php

namespace App\Http\Controllers;

use App\Models\{Category, Yatra};
use Illuminate\Http\Request;

class YatraController extends Controller
{
    public function index(Request $request)
    {
        $query = Yatra::active()->with(['category', 'categories'])->withApprovedReviewSummary();
        $title = 'All Yatras';
        $intro = 'Tailor made authentic yatras to sacred destinations across India, Nepal and Tibet.';
        $banner = null;

        if ($request->filled('type')) {          // domestic | international
            $type = $request->type;
            $query->where(fn ($q) => $q
                ->whereHas('categories', fn ($categories) => $categories->where('type', $type))
                ->orWhereHas('category', fn ($category) => $category->where('type', $type)));
            $title = $request->type === 'international' ? 'International Yatras' : 'Indian Yatras';
        }
        if ($request->filled('region')) {        // east | west | north | south
            $region = $request->region;
            $query->where(fn ($q) => $q
                ->whereHas('categories', fn ($categories) => $categories->where('region', $region))
                ->orWhereHas('category', fn ($category) => $category->where('region', $region)));
            $title = ucfirst($request->region).' India Yatras';
        }
        if ($request->filled('category')) {
            $cat = Category::where('slug', $request->category)->firstOrFail();
            $query->where(fn ($q) => $q
                ->whereHas('categories', fn ($categories) => $categories->whereKey($cat->id))
                ->orWhere('category_id', $cat->id));
            $title = $cat->name;
            $intro = $cat->description ?: $intro;
            $banner = $cat->image_url;
        }
        if ($request->boolean('special')) {
            $query->where('is_special', true);
            $title = 'Special Yatras';
            $intro = 'Jain Tirth, Buddhist circuits, monasteries, Nav Durga, Vaishno Devi, Hemkund Sahib, Ganga Sagar and more.';
        }
        if ($request->filled('q')) {
            $term = '%'.$request->q.'%';
            $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('destination', 'like', $term));
            $title = 'Search: '.$request->q;
        }
        if ($request->filled('duration')) {
            match ($request->duration) {
                'short' => $query->where('duration_days', '<=', 4),
                'medium' => $query->whereBetween('duration_days', [5, 8]),
                'long' => $query->where('duration_days', '>=', 9),
                default => null,
            };
        }

        match ($request->get('sort')) {
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            'duration' => $query->orderBy('duration_days'),
            default => $query->orderBy('sort_order')->orderByDesc('id'),
        };

        return view('yatras.index', [
            'title' => $title,
            'intro' => $intro,
            'banner' => $banner,
            'categories' => Category::orderBy('sort_order')->withCount('yatras')->get(),
            'yatras' => $query->paginate(12)->withQueryString(),
        ]);
    }

    public function show(string $slug)
    {
        $yatra = Yatra::active()->with(['category', 'categories'])->where('slug', $slug)->firstOrFail();
        $categoryIds = $yatra->categories->modelKeys();
        if ($yatra->category_id) {
            $categoryIds[] = $yatra->category_id;
        }
        $relatedQuery = Yatra::active()->withApprovedReviewSummary()->where('id', '!=', $yatra->id);
        if ($categoryIds) {
            $relatedQuery->where(fn ($query) => $query
                ->whereHas('categories', fn ($categories) => $categories->whereIn('categories.id', $categoryIds))
                ->orWhereIn('category_id', $categoryIds));
        }
        $related = $relatedQuery->limit(6)->get();
        $popular = Yatra::active()->withApprovedReviewSummary()->where('is_featured', true)
            ->where('id', '!=', $yatra->id)->whereNotIn('id', $related->modelKeys())
            ->orderBy('sort_order')->limit(8)->get();
        $yatraOptions = Yatra::active()->orderBy('title')->pluck('title', 'id');
        $reviewQuery = $yatra->reviews()->approved();
        $reviewCount = (clone $reviewQuery)->count();
        $reviewAverage = round((clone $reviewQuery)->avg('rating') ?? 0, 1);
        $reviews = $reviewQuery->orderByDesc('is_featured')->orderByDesc('rating')->latest()->limit(6)->get();

        return view('yatras.show', compact('yatra', 'related', 'popular', 'yatraOptions', 'reviews', 'reviewCount', 'reviewAverage'));
    }
}
