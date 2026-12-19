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
                        ];
                    } catch (\Throwable $e) {
                        $shared = ['site' => collect(), 'headerMenuItems' => collect(), 'footerMenuItems' => collect()];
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
