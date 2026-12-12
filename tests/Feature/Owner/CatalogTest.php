<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lets owners create categories', function () {
    $owner = User::factory()->owner()->create();

    $response = $this->actingAs($owner)->post('/owner/categories', [
        'name' => 'Drinks',
    ]);

    $response->assertRedirect('/owner/categories');
    $this->assertDatabaseHas('categories', [
        'name' => 'Drinks',
    ]);
});

it('lets owners rename categories', function () {
    $owner = User::factory()->owner()->create();
    $category = Category::factory()->create([
        'name' => 'Coffee',
    ]);

    $response = $this->actingAs($owner)->put("/owner/categories/{$category->id}", [
        'name' => 'Coffee and tea',
    ]);

    $response->assertRedirect('/owner/categories');
    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
        'name' => 'Coffee and tea',
    ]);
});

it('lets owners delete categories with no products', function () {
    $owner = User::factory()->owner()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($owner)->delete("/owner/categories/{$category->id}");

    $response->assertRedirect('/owner/categories');
    $this->assertDatabaseMissing('categories', [
        'id' => $category->id,
    ]);
});

it('prevents deleting categories that still have products', function () {
    $owner = User::factory()->owner()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->for($category)->create();

    $response = $this->actingAs($owner)->delete("/owner/categories/{$category->id}");

    $response->assertSessionHasErrors('category');
    $this->assertModelExists($category);
    $this->assertModelExists($product);
});

it('lets owners create and update products with Rupiah prices', function () {
    $owner = User::factory()->owner()->create();
    $category = Category::factory()->create();

    $this->actingAs($owner)->post('/owner/products', [
        'name' => 'Es Kopi Susu',
        'category_id' => $category->id,
        'price' => 16000,
        'is_active' => '1',
    ])->assertRedirect('/owner/products');

    $product = Product::query()->where('name', 'Es Kopi Susu')->firstOrFail();
    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'price' => 16000,
        'is_active' => true,
    ]);

    $this->put("/owner/products/{$product->id}", [
        'name' => 'Es Kopi Gula Aren',
        'category_id' => $category->id,
        'price' => 18000,
        'is_active' => '1',
    ])->assertRedirect('/owner/products');

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Es Kopi Gula Aren',
        'price' => 18000,
    ]);
});

it('lets owners delete products', function () {
    $owner = User::factory()->owner()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->for($category)->create();

    $response = $this->actingAs($owner)->delete("/owner/products/{$product->id}");

    $response->assertRedirect('/owner/products');
    $this->assertDatabaseMissing('products', [
        'id' => $product->id,
    ]);
});

it('prevents deleting products that are part of order history', function () {
    $owner = User::factory()->owner()->create();
    $cashier = User::factory()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->for($category)->create();
    $order = Order::factory()->for($cashier)->create();
    $order->items()->create([
        'product_id' => $product->id,
        'product_name' => $product->name,
        'unit_price' => $product->price,
        'quantity' => 1,
        'line_total' => $product->price,
    ]);

    $this->actingAs($owner)->delete("/owner/products/{$product->id}")
        ->assertSessionHasErrors('product');

    $this->assertModelExists($product);
    $this->assertModelExists($order);
});

it('rejects negative product prices', function () {
    $owner = User::factory()->owner()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($owner)->from('/owner/products/create')->post('/owner/products', [
        'name' => 'Invalid drink',
        'category_id' => $category->id,
        'price' => -1,
        'is_active' => '1',
    ]);

    $response->assertSessionHasErrors('price');
    $this->assertDatabaseMissing('products', [
        'name' => 'Invalid drink',
    ]);
});

it('escapes product names in the owner catalog', function () {
    $owner = User::factory()->owner()->create();
    $category = Category::factory()->create();
    Product::factory()->for($category)->create([
        'name' => '<script>alert(1)</script>',
    ]);

    $response = $this->actingAs($owner)->get('/owner/products');

    $response->assertOk()
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

it('does not let cashiers create catalog data', function () {
    $cashier = User::factory()->create();

    $response = $this->actingAs($cashier)->post('/owner/categories', [
        'name' => 'Hidden category',
    ]);

    $response->assertForbidden();
    $this->assertDatabaseMissing('categories', [
        'name' => 'Hidden category',
    ]);
});

it('shows catalog data only in the owner workspace', function () {
    $owner = User::factory()->owner()->create();
    $category = Category::factory()->create([
        'name' => 'Coffee',
    ]);
    $product = Product::factory()->for($category)->create([
        'name' => 'Kopi Susu',
    ]);

    $this->actingAs($owner)->get('/owner/categories')
        ->assertOk()
        ->assertSeeText('Coffee');

    $this->get('/owner/products')
        ->assertOk()
        ->assertSeeText('Kopi Susu');
});

it('renders the owner catalog with mobile menu category tabs', function () {
    $owner = User::factory()->owner()->create();
    $category = Category::factory()->create([
        'name' => 'Minuman',
    ]);
    Product::factory()->for($category)->create([
        'name' => 'Es Kopi Susu',
    ]);

    $this->withoutVite();

    $this->actingAs($owner)->get('/owner/products')
        ->assertOk()
        ->assertSeeText('Menu')
        ->assertSeeText('Semua')
        ->assertSeeText('Minuman')
        ->assertSeeText('Es Kopi Susu')
        ->assertSeeText('Tambah Menu Baru')
        ->assertDontSee('border-2 border-[#f7f7f7] bg-red-500', false);
});

it('filters owner catalog products by category', function () {
    $owner = User::factory()->owner()->create();
    $drinks = Category::factory()->create(['name' => 'Minuman']);
    $food = Category::factory()->create(['name' => 'Makanan']);
    Product::factory()->for($drinks)->create(['name' => 'Es Kopi']);
    Product::factory()->for($food)->create(['name' => 'Roti Bakar']);

    $this->withoutVite();

    $this->actingAs($owner)->get('/owner/products?category_id='.$drinks->id)
        ->assertOk()
        ->assertSeeText('Es Kopi')
        ->assertDontSeeText('Roti Bakar');
});
