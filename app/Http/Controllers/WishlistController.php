<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $wishlistProducts = auth()->user()
            ->wishlistProducts()
            ->with(['category', 'subcategory', 'brand', 'colors', 'sizes', 'reviews.user'])
            ->orderByPivot('created_at', 'desc')
            ->get();

        return view('wishlist.index', array_merge(
            compact('wishlistProducts'),
            $this->catalogViewData()
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $product = Product::where('status', 1)->findOrFail($validated['product_id']);

        auth()->user()->wishlistProducts()->syncWithoutDetaching([$product->id]);

        return back()->with('success', 'Product added to your wishlist');
    }

    public function destroy(Product $product): RedirectResponse
    {
        auth()->user()->wishlistProducts()->detach($product->id);

        return back()->with('success', 'Product removed from your wishlist');
    }

    private function catalogViewData(): array
    {
        return [
            'categories' => Category::with([
                'subcategories' => fn ($query) => $query
                    ->withCount('products')
                    ->with(['childcategories' => fn ($query) => $query->withCount('products')]),
            ])->withCount('products')->has('products')->get(),
            'brands' => Brand::withCount('products')->has('products')->get(),
        ];
    }
}
