<?php

use App\Models\Order;
use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('lets owners create cashier accounts even if a different role is submitted', function () {
    $owner = User::factory()->owner()->create();

    $response = $this->actingAs($owner)->post('/owner/staff', [
        'name' => 'Jamie Cashier',
        'username' => 'jamie',
        'email' => 'jamie@example.test',
        'password' => 'secure-pass-123',
        'password_confirmation' => 'secure-pass-123',
        'role' => UserRole::Owner->value,
    ]);

    $response->assertRedirect('/owner/staff');
    $cashier = User::query()->where('email', 'jamie@example.test')->firstOrFail();
    expect($cashier->role)->toBe(UserRole::Cashier);
    expect($cashier->username)->toBe('jamie');
    expect(Hash::check('secure-pass-123', $cashier->password))->toBeTrue();
});

it('rejects duplicate usernames when creating cashier accounts', function () {
    $owner = User::factory()->owner()->create();
    User::factory()->create(['username' => 'jamie']);

    $this->actingAs($owner)->post('/owner/staff', [
        'name' => 'Duplicate Cashier',
        'username' => 'jamie',
        'email' => 'duplicate@example.test',
        'password' => 'secure-pass-123',
        'password_confirmation' => 'secure-pass-123',
    ])->assertSessionHasErrors('username');

    $this->assertDatabaseMissing('users', ['email' => 'duplicate@example.test']);
});

it('lets owners update cashier details and optionally reset the password', function () {
    $owner = User::factory()->owner()->create();
    $cashier = User::factory()->create([
        'name' => 'Old Name',
        'username' => 'oldcashier',
        'email' => 'old@example.test',
        'password' => 'original-password',
    ]);

    $this->actingAs($owner)->put("/owner/staff/{$cashier->id}", [
        'name' => 'New Name',
        'username' => 'newcashier',
        'email' => 'new@example.test',
        'password' => 'new-secure-pass-456',
        'password_confirmation' => 'new-secure-pass-456',
    ])->assertRedirect('/owner/staff');

    $cashier->refresh();
    expect($cashier->name)->toBe('New Name');
    expect($cashier->username)->toBe('newcashier');
    expect($cashier->email)->toBe('new@example.test');
    expect(Hash::check('new-secure-pass-456', $cashier->password))->toBeTrue();
});

it('does not change a cashier password when the optional password is blank', function () {
    $owner = User::factory()->owner()->create();
    $cashier = User::factory()->create([
        'password' => 'original-password',
    ]);
    $originalHash = $cashier->password;

    $this->actingAs($owner)->put("/owner/staff/{$cashier->id}", [
        'name' => $cashier->name,
        'username' => $cashier->username,
        'email' => $cashier->email,
        'password' => '',
        'password_confirmation' => '',
    ])->assertRedirect('/owner/staff');

    expect($cashier->fresh()->password)->toBe($originalHash);
});

it('lets owners delete cashier accounts without order history', function () {
    $owner = User::factory()->owner()->create();
    $cashier = User::factory()->create();

    $this->actingAs($owner)->delete("/owner/staff/{$cashier->id}")
        ->assertRedirect('/owner/staff');

    $this->assertModelMissing($cashier);
});

it('prevents deleting cashiers who created orders', function () {
    $owner = User::factory()->owner()->create();
    $cashier = User::factory()->create();
    $order = Order::factory()->for($cashier)->create();

    $this->actingAs($owner)->delete("/owner/staff/{$cashier->id}")
        ->assertSessionHasErrors('staff');

    $this->assertModelExists($cashier);
    $this->assertModelExists($order);
});

it('hides owners from staff management and prevents changes to owner accounts', function () {
    $owner = User::factory()->owner()->create();
    $anotherOwner = User::factory()->owner()->create();
    $cashier = User::factory()->create(['username' => 'daily_cashier']);

    $this->actingAs($owner)->get('/owner/staff')
        ->assertOk()
        ->assertSeeText($cashier->username)
        ->assertDontSeeText($anotherOwner->name);

    $this->get("/owner/staff/{$anotherOwner->id}/edit")->assertNotFound();
    $this->put("/owner/staff/{$anotherOwner->id}", [
        'name' => 'Changed Owner',
        'email' => 'changed@example.test',
    ])->assertNotFound();
    $this->delete("/owner/staff/{$anotherOwner->id}")->assertNotFound();

    $this->assertDatabaseHas('users', [
        'id' => $anotherOwner->id,
        'name' => $anotherOwner->name,
    ]);
});

it('forbids cashiers from managing staff accounts', function () {
    $cashier = User::factory()->create();

    $this->actingAs($cashier)->get('/owner/staff')->assertForbidden();
    $this->post('/owner/staff', [
        'name' => 'Unauthorized',
        'username' => 'unauthorized',
        'email' => 'unauthorized@example.test',
        'password' => 'secure-pass-789',
        'password_confirmation' => 'secure-pass-789',
    ])->assertForbidden();

    $this->assertDatabaseMissing('users', [
        'email' => 'unauthorized@example.test',
    ]);
});
