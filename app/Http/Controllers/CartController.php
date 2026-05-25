<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CartController extends Controller
{
    private array $cart;

    public function __construct()
    {
        $this->cart = session()->get('cart', []);
    }

    /**
     * Get the cart items from the session
     *
     * @return View
     */
    public function index() : View
    {
        $this->cart = session()->get('cart', []);
        $cart = $this->cart;
        $cartProducts = Product::whereIn('id', $this->cartProductIds($cart))
            ->get()
            ->keyBy('id');

        return view('cart.index', array_merge(
            compact('cart', 'cartProducts'),
            $this->catalogViewData()
        ));
    }

    /**
     * Add items to the cart
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function addToCart(Request $request) : RedirectResponse
    {
        $this->cart = session()->get('cart', []);

        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'size' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::with(['sizes', 'colors'])->findOrFail($validated['product_id']);

        if (!$product->status || $product->qty < 1) {
            return back()->with('error', 'This product is currently out of stock');
        }

        $size = $validated['size'] ?? null;
        if ($product->sizes->count()) {
            if (! $size || ! $product->sizes->contains('name', $size)) {
                return back()->with('error', 'Please choose a valid size');
            }
        } else {
            $size = 'Default';
        }

        $color = $validated['color'] ?? null;
        if ($product->colors->count()) {
            if (! $color || ! $product->colors->contains('name', $color)) {
                return back()->with('error', 'Please choose a valid color');
            }
        } else {
            $color = 'Default';
        }

        $key = $this->generateCartKey($product->id, $color, $size);
        $existingQty = isset($this->cart[$key]) ? (int) $this->cart[$key]['qty'] : 0;
        $qty = min($existingQty + (int) $validated['qty'], $product->qty);

        if (isset($this->cart[$key]) && $qty === $existingQty) {
            return back()->with('info', 'This product is already at the maximum available quantity');
        }

        $this->cart[$key] = [
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->price,
            'maxQty' => $product->qty,
            'qty' => $qty,
            'image' => $product->thumbnail,
            'size' => $size,
            'color' => $color,
            'coupon_id' => session()->has('applied_coupon') ? session()->get('applied_coupon')->id : null
        ];

        session()->put('cart', $this->cart);
        $this->calculateCartItemsTotal();

        return back()->with('success', 'Product added to your cart');
    }

    /**
     * Update item inside the cart
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function updateCartItem(Request $request) : RedirectResponse
    {
        $this->cart = session()->get('cart', []);

        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'color' => 'required|string|max:255',
            'size' => 'required|string|max:255',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if (!$product->status || $product->qty < 1) {
            return back()->with('error', 'This product is currently out of stock');
        }

        $key = $this->generateCartKey($product->id, $validated['color'], $validated['size']);
        $qty = min((int) $validated['qty'], $product->qty);

        if(isset($this->cart[$key])) {
            $this->cart[$key]['qty'] = $qty;
            $this->cart[$key]['maxQty'] = $product->qty;
            $this->cart[$key]['slug'] = $product->slug;
            //set the new cart session
            session()->put('cart', $this->cart);
            $this->calculateCartItemsTotal();
        }
        return back()->with('success', 'Cart updated successfully');
    }

    /**
     * Remove item from the cart
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function removeCartItem(Request $request) : RedirectResponse
    {
        $this->cart = session()->get('cart', []);

        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'color' => 'required|string|max:255',
            'size' => 'required|string|max:255',
        ]);

        $key = $this->generateCartKey($validated['product_id'], $validated['color'], $validated['size']);
        //check if the product is already in the cart
        if(isset($this->cart[$key])) {
            unset($this->cart[$key]);
            //set the new cart session
            session()->put('cart', $this->cart);
            $this->calculateCartItemsTotal();
        }

        if(empty($this->cart)) {
            session()->forget('applied_coupon');
        }

        return back()->with('success', 'Product removed successfully');
    }

    /**
     * Clear the cart
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function clearCart() : RedirectResponse
    {
        $this->cart = [];
        //remove cart from the session
        session()->forget('cart');
        session()->forget('cartItemsTotal');
        session()->forget('applied_coupon');
        return back()->with('success', 'Cart cleared');
    }

    private function calculateCartItemsTotal() : void
    {
        $total = collect($this->cart)->sum(fn($item) => $item['price'] * $item['qty']);
        session()->put('cartItemsTotal', $total);
    }

    private function generateCartKey(int $productId, string $color, string $size) : string
    {
        return $productId .'-'. $color .'-'. $size;
    }

    private function cartProductIds(array $cart): array
    {
        return collect(array_keys($cart))
            ->map(fn ($key) => (int) explode('-', $key, 2)[0])
            ->filter()
            ->unique()
            ->values()
            ->all();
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
