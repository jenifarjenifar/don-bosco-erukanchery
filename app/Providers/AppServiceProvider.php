<?php

namespace App\Providers;

use App\Http\Composers\FlashNewsComposer;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\News;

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
    public function boot()
    {
        View::composer('frontend.includes.header', function ($view) {
            $flashNews = News::where('category_id', 1)
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

            $view->with('flashNews', $flashNews);
        });

        View::composer('frontend.includes.flashNews', function ($view) {
            $flashNews = News::where('category_id', 1)
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

            $view->with('flashNews', $flashNews);
        });
    }
}