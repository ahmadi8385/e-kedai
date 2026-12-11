<?php

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('links the login page to account registration', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSeeText('Create account')
        ->assertSee(route('register.create'), false);
});

it('shows the setup-code field only while no active owner exists', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSeeText('Set up the first owner')
        ->assertSee('name="setup_code"', false);

    User::factory()->owner()->create();

    $this->get('/register')
        ->assertOk()
        ->assertSeeText('Request account access')
        ->assertDontSee('name="setup_code"', false);
});

it('creates and signs in the first owner with a valid setup code', function () {
    Artisan::call('app:issue-owner-setup-code');
    preg_match('/Owner setup code: ([A-Za-z0-9]+)/', Artisan::output(), $setupCode);

    $this->post('/register', [
        'name' => 'New Shop Owner',
        'username' => 'newowner',
        'email' => 'new-owner@example.test',
        'password' => 'Strong-Owner-Password!42',
        'password_confirmation' => 'Strong-Owner-Password!42',
        'setup_code' => $setupCode[1],
    ])->assertRedirect('/dashboard');

    $owner = User::query()->where('username', 'newowner')->firstOrFail();

    expect($owner->role)->toBe(UserRole::Owner);
    expect($owner->status)->toBe('active');
    $this->assertAuthenticatedAs($owner);
    expect(DB::table('owner_setup_tokens')->count())->toBe(0);
});

it('rejects an invalid setup code without creating the first owner', function () {
    $this->post('/register', [
        'name' => 'New Shop Owner',
        'username' => 'newowner',
        'email' => 'new-owner@example.test',
        'password' => 'Strong-Owner-Password!42',
        'password_confirmation' => 'Strong-Owner-Password!42',
        'setup_code' => 'invalid-code',
    ])->assertSessionHasErrors('setup_code');

    $this->assertDatabaseCount('users', 0);
    $this->assertGuest();
});

it('rejects an expired setup code', function () {
    Artisan::call('app:issue-owner-setup-code');
    preg_match('/Owner setup code: ([A-Za-z0-9]+)/', Artisan::output(), $setupCode);
    DB::table('owner_setup_tokens')->update([
        'expires_at' => now()->subMinute(),
    ]);

    $this->post('/register', [
        'name' => 'New Shop Owner',
        'username' => 'newowner',
        'email' => 'new-owner@example.test',
        'password' => 'Strong-Owner-Password!42',
        'password_confirmation' => 'Strong-Owner-Password!42',
        'setup_code' => $setupCode[1],
    ])->assertSessionHasErrors('setup_code');

    $this->assertDatabaseCount('users', 0);
});

it('creates later registrations as pending and ignores a self-selected owner role', function () {
    User::factory()->owner()->create();

    $this->post('/register', [
        'name' => 'New Staff Member',
        'username' => 'newstaff',
        'email' => 'new-staff@example.test',
        'password' => 'Strong-Staff-Password!42',
        'password_confirmation' => 'Strong-Staff-Password!42',
        'role' => UserRole::Owner->value,
    ])->assertRedirect('/login')
        ->assertSessionHas('status');

    $request = User::query()->where('username', 'newstaff')->firstOrFail();

    expect($request->status)->toBe('pending');
    expect($request->role)->toBe(UserRole::Cashier);
    $this->assertGuest();
});

it('does not allow a pending account to sign in', function () {
    $user = User::factory()->create([
        'username' => 'pendinguser',
        'status' => 'pending',
    ]);

    $this->post('/login', [
        'username' => $user->username,
        'password' => 'password',
    ])->assertSessionHasErrors('username');

    $this->assertGuest();
});
