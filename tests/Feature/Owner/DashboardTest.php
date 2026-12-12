<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows today order value, count, best seller, and recent orders to owners', function () {
    $this->travelTo('2026-12-12 12:00:00');

    $this->withoutVite();

    $owner = User::factory()->owner()->create();
    $cashier = User::factory()->create();
    $popularProduct = Product::factory()->create(['name' => 'Kopi Susu']);
    $otherProduct = Product::factory()->create(['name' => 'Teh Manis']);

    $todayOrder = Order::factory()->for($cashier)->create([
        'total' => 42000,
        'created_at' => now()->setTime(10, 0),
    ]);
    $todayOrder->items()->create([
        'product_id' => $popularProduct->id,
        'product_name' => 'Kopi Susu',
        'unit_price' => 14000,
        'quantity' => 3,
        'line_total' => 42000,
    ]);

    $secondOrder = Order::factory()->for($cashier)->create([
        'total' => 26000,
        'created_at' => now()->setTime(11, 0),
    ]);
    $secondOrder->items()->create([
        'product_id' => $otherProduct->id,
        'product_name' => 'Teh Manis',
        'unit_price' => 6000,
        'quantity' => 2,
        'line_total' => 12000,
    ]);
    $secondOrder->items()->create([
        'product_id' => $popularProduct->id,
        'product_name' => 'Kopi Susu',
        'unit_price' => 14000,
        'quantity' => 1,
        'line_total' => 14000,
    ]);

    $yesterdayOrder = Order::factory()->for($cashier)->create([
        'total' => 99000,
        'created_at' => now()->subDay(),
    ]);
    $yesterdayOrder->items()->create([
        'product_id' => $otherProduct->id,
        'product_name' => 'Teh Manis',
        'unit_price' => 11000,
        'quantity' => 9,
        'line_total' => 99000,
    ]);

    $this->actingAs($owner)->withSession(['display_mode' => 'desktop'])->get('/owner')
        ->assertOk()
        ->assertSeeText('Rp 68.000')
        ->assertSeeText('2 pesanan')
        ->assertSeeText('Kopi Susu')
        ->assertSeeText('4 item terjual')
        ->assertSeeText("Pesanan #{$secondOrder->id}")
        ->assertSeeText("Pesanan #{$todayOrder->id}")
        ->assertSeeText("Pesanan #{$yesterdayOrder->id}");
});

it('uses the configured WITA calendar day for daily order totals', function () {
    expect(config('app.timezone'))->toBe('Asia/Makassar');

    $this->travelTo('2026-12-12 00:30:00');

    $owner = User::factory()->owner()->create();
    $cashier = User::factory()->create();

    Order::factory()->for($cashier)->create([
        'total' => 5000,
        'created_at' => now()->copy()->startOfDay()->addMinutes(15),
    ]);
    Order::factory()->for($cashier)->create([
        'total' => 99000,
        'created_at' => now()->copy()->startOfDay()->subSecond(),
    ]);

    $this->withoutVite();

    $this->actingAs($owner)->withSession(['display_mode' => 'desktop'])->get('/owner')
        ->assertOk()
        ->assertSeeText('Rp 5.000')
        ->assertSeeText('1 pesanan');
});

it('shows an empty state when an owner has no orders', function () {
    $owner = User::factory()->owner()->create();

    $this->withoutVite();

    $this->actingAs($owner)->withSession(['display_mode' => 'desktop'])->get('/owner')
        ->assertOk()
        ->assertSeeText('Belum ada pesanan hari ini')
        ->assertSeeText('Belum ada produk terlaris hari ini');
});

it('prevents cashiers from viewing the owner dashboard', function () {
    $cashier = User::factory()->create();

    $this->actingAs($cashier)->get('/owner')->assertForbidden();
});

it('renders the owner dashboard with the mobile home sections', function () {
    $owner = User::factory()->owner()->create();

    $this->withoutVite();

    $this->actingAs($owner)->get('/owner')
        ->assertOk()
        ->assertSee('Cari menu favoritmu...', false)
        ->assertSeeText('Menu Paling Laris')
        ->assertSeeText('Kategori')
        ->assertSeeText('Pesanan Terakhir')
        ->assertSee('action="'.route('owner.dashboard').'"', false)
        ->assertDontSeeText('Es Kopi Susu Gula Aren')
        ->assertDontSeeText('Selesai')
        ->assertDontSee('border-2 border-[#f7f7f7] bg-red-500', false);
});

it('filters popular products by the dashboard search term', function () {
    $owner = User::factory()->owner()->create();
    $kopi = Product::factory()->create(['name' => 'Es Kopi Susu', 'is_active' => true]);
    Product::factory()->create(['name' => 'Roti Bakar', 'is_active' => true]);

    $this->withoutVite();

    $this->actingAs($owner)->get('/owner?q=Kopi')
        ->assertOk()
        ->assertSeeText('Es Kopi Susu')
        ->assertDontSeeText('Roti Bakar');
});
