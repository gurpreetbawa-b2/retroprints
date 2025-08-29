<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\Seo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();
        // Share $category with all views
        View::composer('*', function ($view) {
            // $seoData = Cache::remember('seoData', 3600, fn() => Seo::first());
            $seoData = Seo::first();
            $category = Category::orderBy('name', 'asc')->get();
            $view->with(['categoryData' => $category , 'seoData' => $seoData]);
        });
    }
}
