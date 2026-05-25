<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /**
     * Store a product review from a customer who bought the product.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:2000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if (!$product->isBoughtByUser($product->id)) {
            return back()->with('error', 'You can review only products you have bought');
        }

        Review::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'product_id' => $product->id,
            ],
            [
                'title' => $validated['title'],
                'body' => $validated['body'],
                'rating' => $validated['rating'],
                'approved' => false,
            ]
        );

        return back()->with('success', 'Review submitted successfully and is pending approval');
    }
}
