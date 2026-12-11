<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('allows an owner to change their password after confirming the current password', function () {
    $owner = User::factory()->owner()->create();

    $this->actingAs($owner)->get('/owner/password')
        ->assertOk()
        ->assertSee('name="current_password"', false)
        ->assertSee('name="password_confirmation"', false);

    $this->actingAs($owner)->put('/owner/password', [
        'current_password' => 'password',
        'password' => 'New-Secure-Password-234',
        'password_confirmation' => 'New-Secure-Password-234',
    ])->assertRedirect('/owner/password')
        ->assertSessionHas('status');

    expect(Hash::check('New-Secure-Password-234', $owner->fresh()->password))->toBeTrue();
    $this->assertAuthenticatedAs($owner);
});

it('keeps the existing password when the current password is incorrect', function () {
    $owner = User::factory()->owner()->create();
    $originalPasswordHash = $owner->password;

    $this->actingAs($owner)->put('/owner/password', [
        'current_password' => 'incorrect-password',
        'password' => 'New-Secure-Password-234',
        'password_confirmation' => 'New-Secure-Password-234',
    ])->assertSessionHasErrors('current_password');

    expect($owner->fresh()->password)->toBe($originalPasswordHash);
});

it('prevents cashiers from accessing the owner password page or changing a password there', function () {
    $cashier = User::factory()->create();

    $this->actingAs($cashier)->get('/owner/password')->assertForbidden();
    $this->put('/owner/password', [
        'current_password' => 'password',
        'password' => 'New-Secure-Password-234',
        'password_confirmation' => 'New-Secure-Password-234',
    ])->assertForbidden();
});
