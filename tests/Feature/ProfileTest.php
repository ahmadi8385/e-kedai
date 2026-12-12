<?php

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
        ->assertSeeText('Kelola usaha')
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
        ->assertDontSeeText('Beranda')
        ->assertSee('grid-cols-3', false)
        ->assertDontSee(route('owner.products.index'), false)
        ->assertSee('href="'.route('orders.create').'"', false);
});

it('renders a phone bottom navigation while keeping the main navigation for wide screens', function () {
    $owner = User::factory()->owner()->create();

    $this->withoutVite();

    $this->actingAs($owner)->get('/owner')
        ->assertOk()
        ->assertSeeText('Beranda')
        ->assertSeeText('Pesanan')
        ->assertSeeText('Menu')
        ->assertSeeText('Profil')
        ->assertSee('fixed inset-x-0 bottom-0', false)
        ->assertSee('sm:pb-28', false)
        ->assertSee('hidden gap-2 overflow-x-auto pb-1 lg:flex', false);
});
