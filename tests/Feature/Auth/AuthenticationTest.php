<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the private sign-in page for guests', function () {
    $response = $this->get('/login');

    $response->assertOk()
        ->assertSeeText('Welcome back')
        ->assertSeeText('Username')
        ->assertSee('name="username"', false)
        ->assertDontSeeText('Email address');
});

it('rejects invalid staff credentials', function () {
    $response = $this->post('/login', [
        'username' => 'shopowner',
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors('username');
    $this->assertGuest();
});

it('authenticates valid staff credentials and rotates the session', function () {
    $user = User::factory()->create([
        'username' => 'shopowner',
        'email' => 'owner@example.test',
    ]);

    $this->get('/login');
    $previousSessionId = $this->app['session.store']->getId();

    $response = $this->post('/login', [
        'username' => 'shopowner',
        'password' => 'password',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($user);
    expect($this->app['session.store']->getId())->not->toBe($previousSessionId);
});

it('does not accept an email address as a username', function () {
    User::factory()->create([
        'username' => 'shopowner',
        'email' => 'owner@example.test',
    ]);

    $this->post('/login', [
        'username' => 'owner@example.test',
        'password' => 'password',
    ])->assertSessionHasErrors('username');

    $this->assertGuest();
});

it('ends an authenticated session after logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->post('/logout');

    $response->assertRedirect('/login');
    $this->assertGuest();
});

it('blocks repeated invalid login attempts', function () {
    $credentials = [
        'username' => 'shopowner',
        'password' => 'wrong-password',
    ];

    foreach (range(1, 5) as $attempt) {
        $this->post('/login', $credentials)->assertSessionHasErrors('username');
    }

    $this->post('/login', $credentials)->assertStatus(429);
});

it('applies the same login throttle to usernames with surrounding whitespace', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post('/login', [
            'username' => 'shopowner',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('username');
    }

    $this->post('/login', [
        'username' => ' shopowner ',
        'password' => 'wrong-password',
    ])->assertStatus(429);
});

it('redirects guests from the dashboard to sign in', function () {
    $response = $this->get('/dashboard');

    $response->assertRedirect('/login');
});

it('sends owners to the owner workspace', function () {
    $owner = User::factory()->owner()->create();

    $response = $this->actingAs($owner)->get('/dashboard');

    $response->assertRedirect('/owner');
});

it('sends cashiers to the cashier beranda', function () {
    $cashier = User::factory()->create();

    $response = $this->actingAs($cashier)->get('/dashboard');

    $response->assertRedirect('/beranda');
});

it('allows owners into the owner workspace', function () {
    $owner = User::factory()->owner()->create();

    $response = $this->actingAs($owner)->withSession(['display_mode' => 'desktop'])->get('/owner');

    $response->assertOk()
        ->assertSeeText('Ringkasan hari ini');
});

it('forbids cashiers from the owner workspace', function () {
    $cashier = User::factory()->create();

    $response = $this->actingAs($cashier)->get('/owner');

    $response->assertForbidden();
});

it('persists the selected role for a staff account', function (string $role) {
    $user = User::factory()->create([
        'role' => $role,
    ]);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'role' => $role,
    ]);
})->with(['owner', 'cashier']);

it('prevents demo account seeding in production', function () {
    $this->app->detectEnvironment(fn () => 'production');

    $this->expectException(RuntimeException::class);
    $this->expectExceptionMessage('Demo seeding is only available in local or testing environments.');
    $this->artisan('db:seed', [
        '--class' => DatabaseSeeder::class,
        '--force' => true,
    ]);
});
