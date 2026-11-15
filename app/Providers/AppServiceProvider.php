<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Pied de page du layout public : catégories racines et leurs sous-catégories
        View::composer('public.layout', function ($view) {
            $view->with(
                'footerCategories',
                Category::whereNull('parent_id')->with('children')->orderBy('name')->take(4)->get()
            );
        });

        // Barre latérale : articles récents et catégories
        View::composer('public.partials.sidebar', function ($view) {
            $view->with([
                'recentArticles' => Article::with('user')->latest()->take(4)->get(),
                'tagCategories' => Category::orderBy('name')->get(),
            ]);
        });
    }
}
