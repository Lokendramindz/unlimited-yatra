<?php

namespace App\Providers;

use App\Models\{MenuItem, Setting};
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Site-wide settings and navigation menus for every public page.
        // Child views use $site inside @section(), so the composer is attached to them too.
        $shared = null;

        View::composer(
            ['layouts.app', 'home', 'contact', 'yatras.*', 'blog.*', 'pages.*'],
            function ($view) use (&$shared) {
                if ($shared === null) {
                    try {
                        $shared = [
                            'site' => Setting::pluck('value', 'key'),
                            'headerMenuItems' => MenuItem::where('location', 'header')
                                ->whereNull('parent_id')
                                ->where('is_active', true)
                                ->with(['children' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
                                ->orderBy('sort_order')
                                ->get(),
                            'footerMenuItems' => MenuItem::where('location', 'footer')
                                ->whereNull('parent_id')
                                ->where('is_active', true)
                                ->orderBy('column_order')
                                ->orderBy('sort_order')
                                ->get(),
                            'searchDestinations' => collect()
                                ->concat(
                                    \App\Models\Category::where('is_popular', true)
                                        ->whereNotNull('image')
                                        ->orderBy('sort_order')
                                        ->get()
                                        ->map(fn ($category) => (object) [
                                            'name' => $category->name,
                                            'image_url' => $category->image_url,
                                            'url' => route('yatras.index', ['category' => $category->slug]),
                                        ])
                                )
                                ->concat(
                                    \App\Models\Yatra::active()
                                        ->where('is_featured', true)
                                        ->orderBy('sort_order')
                                        ->get()
                                        ->groupBy(fn ($yatra) => trim((string) $yatra->destination))
                                        ->map(fn ($yatras) => (object) [
                                            'name' => trim((string) $yatras->first()->destination),
                                            'image_url' => $yatras->first()->image_url,
                                            'url' => route('yatras.index', ['q' => trim((string) $yatras->first()->destination)]),
                                        ])
                                        ->filter(fn ($destination) => $destination->name !== '')
                                        ->values()
                                )
                                ->unique('name')
                                ->take(8)
                                ->values(),
                        ];
                    } catch (\Throwable $e) {
                        $shared = ['site' => collect(), 'headerMenuItems' => collect(), 'footerMenuItems' => collect(), 'searchDestinations' => collect()];
                    }
                }
                $view->with($shared);
            }
        );

        View::composer(['admin.*', 'admin.login'], function ($view) {
            try {
                $adminLogo = Setting::where('key', 'admin_logo')->value('value');
                $headerLogo = $adminLogo ?: Setting::where('key', 'header_logo')->value('value');
            } catch (\Throwable $e) {
                $headerLogo = null;
            }

            $view->with('adminHeaderLogo', $headerLogo);
        });
    }
}
