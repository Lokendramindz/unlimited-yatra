<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Enquiry, Post, Subscriber, Yatra};
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $start = now()->subDays(29)->startOfDay();
        $enquiriesByDay = Enquiry::where('created_at', '>=', $start)
            ->get(['created_at'])
            ->groupBy(fn ($enquiry) => $enquiry->created_at->toDateString())
            ->map->count();

        $trendLabels = [];
        $trendValues = [];
        for ($date = $start->copy(); $date <= now()->startOfDay(); $date->addDay()) {
            $key = $date->toDateString();
            $trendLabels[] = $date->format('d M');
            $trendValues[] = $enquiriesByDay->get($key, 0);
        }

        $newThisWeek = Enquiry::where('created_at', '>=', now()->subDays(6)->startOfDay())->count();
        $newPreviousWeek = Enquiry::whereBetween('created_at', [now()->subDays(13)->startOfDay(), now()->subDays(7)->endOfDay()])->count();
        $weekChange = $newPreviousWeek > 0
            ? round((($newThisWeek - $newPreviousWeek) / $newPreviousWeek) * 100)
            : ($newThisWeek > 0 ? 100 : 0);

        return view('admin.dashboard', [
            'stats' => [
                'Total Yatras' => Yatra::count(),
                'New Enquiries' => Enquiry::where('status', 'new')->count(),
                'All Enquiries' => Enquiry::count(),
                'Blog Posts' => Post::count(),
                'Subscribers' => Subscriber::count(),
            ],
            'latest' => Enquiry::with('yatra')->latest()->limit(8)->get(),
            'latestPosts' => Post::with('author')->latest('published_at')->limit(5)->get(),
            'trendLabels' => $trendLabels,
            'trendValues' => $trendValues,
            'statusLabels' => ['New', 'Contacted', 'Converted', 'Closed'],
            'statusValues' => [
                Enquiry::where('status', 'new')->count(),
                Enquiry::where('status', 'contacted')->count(),
                Enquiry::where('status', 'converted')->count(),
                Enquiry::where('status', 'closed')->count(),
            ],
            'newThisWeek' => $newThisWeek,
            'weekChange' => $weekChange,
            'conversionRate' => Enquiry::count() > 0
                ? round((Enquiry::where('status', 'converted')->count() / Enquiry::count()) * 100)
                : 0,
            'activePosts' => Post::where('is_active', true)->count(),
            'activeYatras' => Yatra::where('is_active', true)->count(),
        ]);
    }
}
