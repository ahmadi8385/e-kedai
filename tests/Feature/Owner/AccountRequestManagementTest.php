<?php

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows owners to review a pending account request and choose its role', function (string $role) {
    $owner = User::factory()->owner()->create();
    $request = User::factory()->create([
        'name' => 'Pending Staff',
        'username' => 'pending_staff',
        'email' => 'pending-staff@example.test',
        'status' => 'pending',
    ]);

    $this->actingAs($owner)->get('/owner/account-requests')
        ->assertOk()
        ->assertSeeText($request->username)
        ->assertSeeText($request->email);

    $this->put("/owner/account-requests/{$request->id}", [
        'role' => $role,
    ])->assertRedirect('/owner/account-requests');

    expect($request->fresh()->role)->toBe(UserRole::from($role));
    expect($request->fresh()->status)->toBe('active');
})->with([
    'cashier' => UserRole::Cashier->value,
    'owner' => UserRole::Owner->value,
]);

it('lets owners reject pending account requests', function () {
    $owner = User::factory()->owner()->create();
    $request = User::factory()->create(['status' => 'pending']);

    $this->actingAs($owner)->delete("/owner/account-requests/{$request->id}")
        ->assertRedirect('/owner/account-requests');

    $this->assertModelMissing($request);
});

it('forbids cashiers from reviewing or approving account requests', function () {
    $cashier = User::factory()->create();
    $request = User::factory()->create(['status' => 'pending']);

    $this->actingAs($cashier)->get('/owner/account-requests')->assertForbidden();
    $this->put("/owner/account-requests/{$request->id}", [
        'role' => UserRole::Owner->value,
    ])->assertForbidden();
    $this->delete("/owner/account-requests/{$request->id}")->assertForbidden();

    expect($request->fresh()->status)->toBe('pending');
    expect($request->fresh()->role)->toBe(UserRole::Cashier);
});

it('does not allow owners to approve an account that is already active', function () {
    $owner = User::factory()->owner()->create();
    $cashier = User::factory()->create(['status' => 'active']);

    $this->actingAs($owner)->put("/owner/account-requests/{$cashier->id}", [
        'role' => UserRole::Owner->value,
    ])->assertNotFound();

    expect($cashier->fresh()->role)->toBe(UserRole::Cashier);
});

it('shows validation errors when an owner submits an unsupported role', function () {
    $owner = User::factory()->owner()->create();
    $request = User::factory()->create(['status' => 'pending']);

    $this->actingAs($owner)
        ->from('/owner/account-requests')
        ->followingRedirects()
        ->put("/owner/account-requests/{$request->id}", [
            'role' => 'manager',
        ])
        ->assertOk()
        ->assertSeeText('The selected role is invalid.');
});

it('does not show pending requests as active staff accounts', function () {
    $owner = User::factory()->owner()->create();
    $request = User::factory()->create([
        'name' => 'Pending Staff',
        'status' => 'pending',
    ]);

    $this->actingAs($owner)->get('/owner/staff')
        ->assertOk()
        ->assertDontSeeText($request->name);
});
