<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartWishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_added_to_cart_and_quantity_is_capped_by_stock(): void
    {
        [$product, $size, $color] = $this->createCatalogProduct(qty: 5);

        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'size' => $size->name,
            'color' => $color->name,
            'qty' => 2,
        ])->assertRedirect();

        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'size' => $size->name,
            'color' => $color->name,
            'qty' => 10,
        ])->assertRedirect();

        $cart = session('cart');
        $item = reset($cart);

        $this->assertSame(5, $item['qty']);
        $this->assertSame(125, session('cartItemsTotal'));
    }

    public function test_authenticated_user_can_add_and_remove_wishlist_product(): void
    {
        [$product] = $this->createCatalogProduct();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('wishlist.store'), ['product_id' => $product->id])
            ->assertRedirect();

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->actingAs($user)
            ->delete(route('wishlist.destroy', $product->slug))
            ->assertRedirect();

        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    private function createCatalogProduct(int $qty = 10): array
    {
        $category = Category::create(['name' => 'Clothing']);
        $subcategory = Subcategory::create([
            'name' => 'Men',
            'category_id' => $category->id,
        ]);
        $childcategory = Childcategory::create([
            'name' => 'T-Shirts',
            'subcategory_id' => $subcategory->id,
        ]);
        $brand = Brand::create(['name' => 'Nike']);
        $size = Size::create(['name' => 'M']);
        $color = Color::create(['name' => 'Black']);

        $product = Product::create([
            'name' => 'Test T-Shirt',
            'description' => '<p>Comfortable cotton t-shirt.</p>',
            'qty' => $qty,
            'price' => 25,
            'old_price' => 30,
            'discount' => 17,
            'thumbnail' => '/storage/images/products/mens-tshirt.jpg',
            'category_id' => $category->id,
            'subcategory_id' => $subcategory->id,
            'childcategory_id' => $childcategory->id,
            'brand_id' => $brand->id,
            'status' => 1,
        ]);

        $product->sizes()->attach($size->id);
        $product->colors()->attach($color->id);

        return [$product, $size, $color];
    }
}
