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
            ['product_id' => $product->id, 'quantity' => 1],
        ],
    ]);

    $order = Order::query()->firstOrFail();
    $response->assertRedirect("/orders/{$order->id}");

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'user_id' => $cashier->id,
        'total' => 16000,
        'completed' => false,
    ]);
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_name' => 'Iced coffee',
        'unit_price' => 16000,
        'quantity' => 1,
        'line_total' => 16000,
    ]);
});

it('lets cashiers and owners change an order completion state', function (string $role) {
    $user = $role === 'owner'
        ? User::factory()->owner()->create()
        : User::factory()->create();
    $order = Order::factory()->create();

    $this->actingAs($user)
        ->patch("/orders/{$order->id}/completion", ['completed' => true])
        ->assertRedirect("/orders/{$order->id}");

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'completed' => true,
    ]);

    $this->patch("/orders/{$order->id}/completion", ['completed' => false])
        ->assertRedirect("/orders/{$order->id}");

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'completed' => false,
    ]);
})->with(['cashier', 'owner']);

it('rejects invalid order completion values', function () {
    $user = User::factory()->create();
    $order = Order::factory()->create();

    $this->actingAs($user)
        ->patch("/orders/{$order->id}/completion", ['completed' => 'finished'])
        ->assertSessionHasErrors('completed');

    expect($order->fresh()->completed)->toBeFalse();
});

it('requires authentication to update order completion', function () {
    $order = Order::factory()->create();

    $this->patch("/orders/{$order->id}/completion", ['completed' => true])
        ->assertRedirect('/login');
});

it('returns not found when updating a nonexistent order', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('orders.completion.update', 999999), ['completed' => true])
        ->assertNotFound();
});

it('shows order completion status and the opposite action to both roles', function (string $role, bool $completed) {
    $user = $role === 'owner'
        ? User::factory()->owner()->create()
        : User::factory()->create();
    $order = Order::factory()->create(['completed' => $completed]);
    $expectedStatus = $completed ? 'Done' : 'Not done';
    $expectedAction = $completed ? 'Mark not done' : 'Mark done';
    $nextValue = $completed ? '0' : '1';

    $this->withoutVite();

    $this->actingAs($user)->get('/orders')
        ->assertOk()
        ->assertSeeText($expectedStatus);

    $this->get("/orders/{$order->id}")
        ->assertOk()
        ->assertSeeText($expectedStatus)
        ->assertSeeText($expectedAction)
        ->assertSee('action="'.route('orders.completion.update', $order).'"', false)
        ->assertSee('method="POST"', false)
        ->assertSee('name="_method" value="PATCH"', false)
        ->assertSee('name="completed" value="'.$nextValue.'"', false);
})->with([
    'cashier and not done' => ['cashier', false],
    'cashier and done' => ['cashier', true],
    'owner and not done' => ['owner', false],
    'owner and done' => ['owner', true],
]);

it('shows cashiers a read-only catalog of active product cards', function () {
    $cashier = User::factory()->create();
    $category = Category::factory()->create(['name' => 'Minuman']);
    Product::factory()->for($category)->create([
        'name' => 'Iced coffee',
        'is_active' => true,
    ]);
    Product::factory()->for($category)->create([
        'name' => 'Seasonal tea',
        'is_active' => false,
    ]);

    $this->withoutVite();

    $this->actingAs($cashier)->get('/menu')
        ->assertOk()
        ->assertSeeText('Minuman')
        ->assertSeeText('Iced coffee')
        ->assertDontSeeText('Seasonal tea')
        ->assertSee('name="product_ids[]"', false)
        ->assertSee('data-category-filter', false)
        ->assertSee('Photo not available')
        ->assertDontSeeText('Edit')
        ->assertDontSeeText('Tambah Menu Baru')
        ->assertDontSee(route('owner.products.create'), false);
});

it('preserves selected products when cashiers return from order review', function () {
    $cashier = User::factory()->create();
    $product = Product::factory()->for(Category::factory())->create([
        'name' => 'Iced coffee',
    ]);

    $this->withoutVite();

    $this->actingAs($cashier)->get('/menu?'.http_build_query([
        'product_ids' => [$product->id],
    ]))
        ->assertOk()
        ->assertSee('value="'.$product->id.'" class="peer sr-only" data-menu-product checked', false);
});

it('drops products that are no longer active when restoring a cashier selection', function () {
    $cashier = User::factory()->create();
    $category = Category::factory()->create();
    $activeProduct = Product::factory()->for($category)->create([
        'name' => 'Iced coffee',
    ]);
    $inactiveProduct = Product::factory()->for($category)->create([
        'name' => 'Seasonal tea',
        'is_active' => false,
    ]);

    $this->withoutVite();

    $this->actingAs($cashier)->get('/menu?'.http_build_query([
        'product_ids' => [$activeProduct->id, $inactiveProduct->id],
    ]))
        ->assertOk()
        ->assertSeeText('Iced coffee')
        ->assertDontSeeText('Seasonal tea')
        ->assertSeeText('Some selected menu items are no longer available');
});

it('lets cashiers review and create an order with multiple products using database prices', function () {
    $cashier = User::factory()->create();
    $category = Category::factory()->create();
    $coffee = Product::factory()->for($category)->create([
        'name' => 'Iced coffee',
        'price' => 16000,
    ]);
    $tea = Product::factory()->for($category)->create([
        'name' => 'Lemon tea',
        'price' => 8000,
    ]);

    $this->withoutVite();

    $this->actingAs($cashier)
        ->get('/orders/create?'.http_build_query([
            'product_ids' => [$coffee->id, $tea->id],
        ]))
        ->assertOk()
        ->assertSeeText('Review Pesanan')
        ->assertSeeText('Iced coffee')
        ->assertSeeText('Lemon tea')
        ->assertSee('name="items[0][product_id]" value="'.$coffee->id.'"', false)
        ->assertSee('name="items[0][quantity]" value="1"', false)
        ->assertSee('name="items[1][product_id]" value="'.$tea->id.'"', false)
        ->assertSee('name="items[1][quantity]" value="1"', false)
        ->assertDontSeeText('Quantity');

    $response = $this->post('/orders', [
        'total' => 1,
        'items' => [
            ['product_id' => $coffee->id, 'quantity' => 1],
            ['product_id' => $tea->id, 'quantity' => 1],
        ],
    ]);

    $order = Order::query()->firstOrFail();
    $response->assertRedirect("/orders/{$order->id}");
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'user_id' => $cashier->id,
        'total' => 24000,
    ]);
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $coffee->id,
        'quantity' => 1,
        'unit_price' => 16000,
        'line_total' => 16000,
    ]);
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $tea->id,
        'quantity' => 1,
        'unit_price' => 8000,
        'line_total' => 8000,
    ]);
});

it('redirects cashiers to the menu when no products are selected', function () {
    $cashier = User::factory()->create();

    $this->actingAs($cashier)->get('/orders/create')
        ->assertRedirect('/menu');
});

it('rejects duplicate products from cashier order reviews', function () {
    $cashier = User::factory()->create();
    $activeProduct = Product::factory()->for(Category::factory())->create();

    $this->actingAs($cashier)
        ->from('/menu')
        ->get('/orders/create?'.http_build_query([
            'product_ids' => [$activeProduct->id, $activeProduct->id],
        ]))
        ->assertRedirect('/menu')
        ->assertSessionHasErrors('product_ids.1');
});

it('rejects inactive products from cashier order reviews', function () {
    $cashier = User::factory()->create();
    $inactiveProduct = Product::factory()->for(Category::factory())->create([
        'is_active' => false,
    ]);

    $this->actingAs($cashier)
        ->from('/menu')
        ->get('/orders/create?'.http_build_query([
            'product_ids' => [$inactiveProduct->id],
        ]))
        ->assertRedirect('/menu')
        ->assertSessionHasErrors('product_ids.0');
});

it('rejects cashier order items with more than one unit', function () {
    $cashier = User::factory()->create();
    $product = Product::factory()->for(Category::factory())->create();

    $this->actingAs($cashier)->post('/orders', [
        'items' => [
            ['product_id' => $product->id, 'quantity' => 2],
        ],
    ])
        ->assertSessionHasErrors('items.0.quantity');

    $this->assertDatabaseCount('orders', 0);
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

it('shows cashiers an owner-style mobile beranda with their order actions', function () {
    $cashier = User::factory()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->for($category)->create([
        'name' => 'Es Kopi Susu',
        'is_active' => true,
    ]);

    $this->withoutVite();

    $this->actingAs($cashier)->get('/beranda')
        ->assertOk()
        ->assertSeeText('Hai, '.$cashier->name)
        ->assertSee('Cari menu favoritmu...', false)
        ->assertSeeText('Menu Paling Laris')
        ->assertSeeText('Kategori')
        ->assertSeeText('Pesanan Terakhir')
        ->assertSeeText('Es Kopi Susu')
        ->assertSee('/menu', false)
        ->assertDontSee(route('orders.create'), false)
        ->assertDontSee(route('owner.products.index'), false)
        ->assertDontSeeText('Kelola usaha');
});

it('renders cashier menu product cards with photo placeholders and no quantity controls', function () {
    $cashier = User::factory()->create();
    Product::factory()->for(Category::factory())->create([
        'name' => 'Iced coffee',
    ]);

    $this->withoutVite();

    $this->actingAs($cashier)->get('/menu')
        ->assertOk()
        ->assertSeeText('Photo not available')
        ->assertSee('name="product_ids[]"', false)
        ->assertDontSeeText('Quantity');
});

it('keeps the visible quantity field on the owner order form', function () {
    $owner = User::factory()->owner()->create();
    Product::factory()->for(Category::factory())->create();

    $this->withoutVite();

    $this->actingAs($owner)->get('/orders/create')
        ->assertOk()
        ->assertSeeText('Quantity')
        ->assertSee('name="items[0][quantity]" type="number"', false);
});
