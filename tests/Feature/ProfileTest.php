<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows owner account details and shop management links on the profile page', function () {
    $owner = User::factory()->owner()->create([
        'name' => 'Pemilik Kedai',
        'email' => 'pemilik@example.test',
    ]);

    $this->withoutVite();

    $this->actingAs($owner)->get('/profile')
        ->assertOk()
        ->assertSeeText('Profil')
        ->assertSeeText('Pemilik Kedai')
        ->assertSeeText('pemilik@example.test')
        ->assertSeeText('Pemilik')
        ->assertSeeText('Kelola Usaha')
        ->assertSee(route('owner.products.index'), false)
        ->assertSee(route('owner.categories.index'), false)
        ->assertSee(route('owner.staff.index'), false);
});

it('shows cashiers only their available profile and order menu links', function () {
    $cashier = User::factory()->create([
        'name' => 'Kasir Kedai',
        'email' => 'kasir@example.test',
    ]);

    $this->withoutVite();

    $this->actingAs($cashier)->get('/profile')
        ->assertOk()
        ->assertSeeText('Kasir Kedai')
        ->assertSeeText('Kasir')
        ->assertDontSeeText('Kelola usaha')
        ->assertSeeText('Beranda')
        ->assertSee('grid-cols-4', false)
        ->assertDontSee(route('owner.products.index'), false)
        ->assertSee('href="'.route('orders.create').'"', false);
});

it('renders a phone bottom navigation while keeping the main navigation for wide screens', function () {
    $owner = User::factory()->owner()->create();

    $this->withoutVite();

    $this->actingAs($owner)->withSession(['display_mode' => 'desktop'])->get('/owner')
        ->assertOk()
        ->assertSeeText('Beranda')
        ->assertSeeText('Pesanan')
        ->assertSeeText('Menu')
        ->assertSeeText('Profil')
        ->assertSee('Navigasi utama', false)
        ->assertDontSee('fixed inset-x-0 bottom-0', false);
});

it('renders the profile page with mobile account sections', function () {
    $cashier = User::factory()->create();
    $owner = User::factory()->owner()->create([
        'name' => 'Pemilik Kedai',
        'email' => 'pemilik@example.test',
    ]);
    $category = Category::factory()->create();
    Product::factory()->for($category)->create(['is_active' => true]);
    Product::factory()->for($category)->create(['is_active' => false]);
    $order = Order::factory()->for($cashier)->create(['total' => 16000]);

    $this->withoutVite();

    $this->actingAs($owner)->get('/profile')
        ->assertOk()
        ->assertSeeText('Ringkasan Hari Ini')
        ->assertSeeText('Kelola Usaha')
        ->assertSeeText('Lainnya')
        ->assertSeeText('Kedai Kita')
        ->assertDontSeeText('Rp 650.000')
        ->assertDontSeeText('Rp 320.000')
        ->assertSeeText('Rp 16.000')
        ->assertSee(route('owner.products.index'), false)
        ->assertSee(route('owner.categories.index'), false)
        ->assertSee(route('owner.password.edit'), false);
});

it('uses the phone layout by default and lets the user choose the desktop layout', function () {
    $owner = User::factory()->owner()->create();

    $this->withoutVite();

    $this->actingAs($owner)->get('/owner')
        ->assertOk()
        ->assertSee('max-w-md', false)
        ->assertSee('Tampilan Situs', false)
        ->assertDontSee('Situs Desktop Aktif', false);

    $this->post('/display-mode', ['mode' => 'desktop'])
        ->assertRedirect();

    $this->get('/owner')
        ->assertOk()
        ->assertSee('Situs Desktop Aktif', false)
        ->assertSee('max-w-7xl', false);

    $this->post('/display-mode', ['mode' => 'mobile'])
        ->assertRedirect();

    $this->get('/owner')
        ->assertOk()
        ->assertSee('max-w-md', false)
        ->assertDontSee('Situs Desktop Aktif', false);
});
