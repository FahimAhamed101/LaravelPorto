<?php

namespace App\Http\Controllers;

use App\Models\Size;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Product;
use App\Models\Category;
use Illuminate\View\View;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use App\Models\Childcategory;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    /**
     * Get product by slug
     */
    public function show(Product $product) : View
    {
        $product->load(['category','subcategory','childcategory','brand','colors','sizes','reviews.user']);

        $relatedProducts = $this->productQuery()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->latest()
            ->take(8)
            ->get();

        $previousProduct = Product::where('id', '<', $product->id)->latest('id')->first();
        $nextProduct = Product::where('id', '>', $product->id)->oldest('id')->first();

        return view('products.show', array_merge(
            compact('product', 'relatedProducts', 'previousProduct', 'nextProduct'),
            $this->catalogViewData(),
            ['wishlistProductIds' => $this->wishlistProductIds()]
        ));
    }

    /**
     * Get all the products
     */
    public function index(Request $request) : View
    {
        $perPage = $request->input('per_page', 8);
        $products = $this->productQuery()
            ->latest()
            ->paginate($perPage);

        return view('home', $this->homeViewData($products));
    }

    /**
     * Get products ordered by name,price,date
     */
    public function orderProducts(Request $request) : View | RedirectResponse
    {
        if($request->input('field')) {
            //get the field and check if exists 
            $allowedFields = ['name','price','created_at','date'];
            $field = in_array($request->input('field'),$allowedFields) ? $request->input('field') : 'name';
            $field = $field === 'date' ? 'created_at' : $field;
            //get the direction and check if exists 
            $allowedDirections = ['asc','desc'];
            $direction = in_array($request->input('direction'),$allowedDirections) ? $request->input('direction') : 'asc';
            //get products ordered by field and direction
            $products = $this->productQuery()
                ->orderBy($field,$direction)
                ->paginate(8);
            //return the view
            return view('home', $this->homeViewData($products));
        }else {
            return to_route('home')->with('error','Please choose a field to order by');
        }
    }

    /**
     * Get all products by subcategory
     */
    public function productsBySubcategory(Subcategory $subcategory) : View
    {
        //get products by subcategory
        $products = $subcategory->products()
            ->with(['category','brand','colors','sizes','reviews.user'])
            ->paginate(8);
        //return the view
        return view('home', $this->homeViewData($products));
    }

    /**
     * Get all products by subcategory
     */
    public function productsByChildcategory(Childcategory $childcategory) : View
    {
        //get products by childcategory
        $products = $childcategory->products()
            ->with(['category','brand','colors','sizes','reviews.user'])
            ->paginate(8);
        //return the view
        return view('home', $this->homeViewData($products));
    }

    /**
     * Get all products by brand
     */
    public function productsByBrand(Brand $brand) : View
    {
        //get products by brand
        $products = $brand->products()
            ->with(['category','brand','colors','sizes','reviews.user'])
            ->paginate(8);
        //return the view
        return view('home', $this->homeViewData($products));
    }

    /**
     * Get all products by size
     */
    public function productsBySize(Size $size) : View
    {
        //get products by size
        $products = $size->products()
            ->with(['category','brand','colors','sizes','reviews.user'])
            ->paginate(8);
        //return the view
        return view('home', $this->homeViewData($products));
    }

    /**
     * Get all products by color
     */
    public function productsByColor(Color $color) : View
    {
        //get products by color
        $products = $color->products()
            ->with(['category','brand','colors','sizes','reviews.user'])
            ->paginate(8);
        //return the view
        return view('home', $this->homeViewData($products));
    }

    /**
     * Search for products by term
     */
    public function searchProducts(Request $request) : View
    {
        //validate the data
        $validated = $request->validate([
            'searchTerm' => 'required|string|max:255'
        ]);

        //remove tags from the search term
        $query = strip_tags($validated['searchTerm']);

        //get products by search term
        $products = $this->productQuery()
            ->whereAny([
                'name',
                'description'
            ], 'LIKE' , "%$query%")
            ->paginate(8);
        
        //return the view
        return view('home', $this->homeViewData($products));
    }

    private function productQuery()
    {
        return Product::with(['category','subcategory','childcategory','brand','colors','sizes','reviews.user']);
    }

    private function homeViewData($products): array
    {
        return [
            'products' => $products,
            'featuredProducts' => $this->productQuery()->where('status', 1)->latest()->take(8)->get(),
            'latestProducts' => $this->productQuery()->latest()->take(4)->get(),
            'topRatedProducts' => $this->productQuery()->withAvg('reviews', 'rating')->orderByDesc('reviews_avg_rating')->take(4)->get(),
            'bestSellingProducts' => $this->productQuery()->inRandomOrder()->take(4)->get(),
            'wishlistProductIds' => $this->wishlistProductIds(),
            ...$this->catalogViewData(),
        ];
    }

    private function wishlistProductIds(): array
    {
        if (! auth()->check()) {
            return [];
        }

        return auth()->user()
            ->wishlistProducts()
            ->pluck('products.id')
            ->map(fn ($id) => (int) $id)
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
            'colors' => Color::withCount('products')->has('products')->get(),
            'sizes' => Size::withCount('products')->has('products')->get(),
        ];
    }
}
