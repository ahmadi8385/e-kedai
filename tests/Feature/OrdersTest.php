<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lets cashiers create orders using active products and saves price snapshots', function () {
    $cashier = User::factory()->create();
    $product = Product::factory()->for(Category::factory())->create([
        'name' => 'Iced coffee',
        'price' => 16000,
    ]);

    $response = $this->actingAs($cashier)->post('/orders', [
        'total' => 1,
        'items' => [
            ['product_id' => $product->id, 'quantity' => 2],
        ],
    ]);

    $order = Order::query()->firstOrFail();
    $response->assertRedirect("/orders/{$order->id}");

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'user_id' => $cashier->id,
        'total' => 32000,
    ]);
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_name' => 'Iced coffee',
        'unit_price' => 16000,
        'quantity' => 2,
        'line_total' => 32000,
    ]);
});

it('lets cashiers and owners read the shared order list and details', function () {
    $cashier = User::factory()->create();
    $owner = User::factory()->owner()->create();
    $product = Product::factory()->for(Category::factory())->create();
    $order = Order::factory()->for($cashier)->create();
    $order->items()->create([
        'product_id' => $product->id,
        'product_name' => $product->name,
        'unit_price' => $product->price,
        'quantity' => 1,
        'line_total' => $product->price,
    ]);

    $this->actingAs($cashier)->get('/orders')
        ->assertOk()
        ->assertSeeText("Order #{$order->id}");
    $this->get("/orders/{$order->id}")
        ->assertOk()
        ->assertSeeText($product->name);

    $this->actingAs($owner)->get('/orders')
        ->assertOk()
        ->assertSeeText("Order #{$order->id}");
});

it('lets owners edit orders without changing saved item prices', function () {
    $owner = User::factory()->owner()->create();
    $product = Product::factory()->for(Category::factory())->create([
        'name' => 'Iced coffee',
        'price' => 16000,
    ]);
    $order = Order::factory()->for(User::factory())->create();
    $order->items()->create([
        'product_id' => $product->id,
        'product_name' => $product->name,
        'unit_price' => 16000,
        'quantity' => 1,
        'line_total' => 16000,
    ]);
    $product->update([
        'name' => 'Premium iced coffee',
        'price' => 20000,
    ]);

    $response = $this->actingAs($owner)->put("/orders/{$order->id}", [
        'items' => [
            ['product_id' => $product->id, 'quantity' => 2],
        ],
    ]);

    $response->assertRedirect("/orders/{$order->id}");
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_name' => 'Iced coffee',
        'unit_price' => 16000,
        'quantity' => 2,
        'line_total' => 32000,
    ]);
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'total' => 32000,
    ]);
});

it('prevents cashiers from changing or deleting existing orders', function () {
    $cashier = User::factory()->create();
    $order = Order::factory()->create();

    $this->actingAs($cashier)->put("/orders/{$order->id}", [
        'items' => [],
    ])->assertForbidden();

    $this->delete("/orders/{$order->id}")->assertForbidden();
    $this->assertModelExists($order);
});

it('rejects inactive products and invalid quantities when creating an order', function () {
    $cashier = User::factory()->create();
    $product = Product::factory()->for(Category::factory())->create([
        'is_active' => false,
    ]);

    $response = $this->actingAs($cashier)->post('/orders', [
        'items' => [
            ['product_id' => $product->id, 'quantity' => 0],
        ],
    ]);

    $response->assertSessionHasErrors(['items.0.product_id', 'items.0.quantity']);
    $this->assertDatabaseCount('orders', 0);
});

it('escapes order item names in order details', function () {
    $cashier = User::factory()->create();
    $product = Product::factory()->for(Category::factory())->create([
        'name' => '<script>alert(1)</script>',
    ]);
    $order = Order::factory()->for($cashier)->create();
    $order->items()->create([
        'product_id' => $product->id,
        'product_name' => $product->name,
        'unit_price' => $product->price,
        'quantity' => 1,
        'line_total' => $product->price,
    ]);

    $response = $this->actingAs($cashier)->get("/orders/{$order->id}");

    $response->assertOk()
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});
