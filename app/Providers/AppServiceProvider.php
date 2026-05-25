<?php

namespace App\Providers;

use App\Models\Size;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Category;
use Illuminate\Pagination\Paginator;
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
       //
        Paginator::useBootstrapFive();
        //share data with the navbar
        View::composer('layouts.partials.navbar', function($view) {
            $view->with([
                'categories' => Category::with([
                    'subcategories' => fn ($query) => $query
                        ->withCount('products')
                        ->with(['childcategories' => fn ($query) => $query->withCount('products')]),
                ])->withCount('products')->has('products')->get(),
                'brands' => Brand::withCount('products')->has('products')->get(),
                'colors' => Color::withCount('products')->has('products')->get(),
                'sizes' => Size::withCount('products')->has('products')->get(),
            ]);
        });
    }
    
}
