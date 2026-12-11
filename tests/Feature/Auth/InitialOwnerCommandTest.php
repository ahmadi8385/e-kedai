<?php

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

it('creates an owner account with a hashed password', function () {
    $this->artisan('app:create-owner')
        ->expectsQuestion('Owner name', 'Shop Owner')
        ->expectsQuestion('Owner username', 'shopowner')
        ->expectsQuestion('Owner email', 'owner@example.test')
        ->expectsQuestion('Owner password', 'Owner-Safe-Password!42')
        ->expectsQuestion('Confirm owner password', 'Owner-Safe-Password!42')
        ->assertExitCode(0);

    $owner = User::query()->where('email', 'owner@example.test')->firstOrFail();

    expect($owner->role)->toBe(UserRole::Owner);
    expect($owner->username)->toBe('shopowner');
    expect(Hash::check('Owner-Safe-Password!42', $owner->password))->toBeTrue();
});

it('does not create another owner when one already exists', function () {
    User::factory()->owner()->create();

    $this->artisan('app:create-owner')
        ->assertExitCode(1);

    $this->assertDatabaseCount('users', 1);
});

it('backfills existing accounts with unique usernames derived from email addresses', function () {
    $migrationPath = glob(database_path('migrations/*add_username_to_users_table.php'))[0];
    $migration = require $migrationPath;
    $migration->down();

    $now = now();
    DB::table('users')->insert([
        [
            'name' => 'First Staff',
            'email' => 'staff@example.test',
            'password' => 'hashed-password',
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'name' => 'Second Staff',
            'email' => 'STAFF@other.test',
            'password' => 'hashed-password',
            'created_at' => $now,
            'updated_at' => $now,
        ],
    ]);

    $migration->up();

    expect(Schema::hasColumn('users', 'username'))->toBeTrue();
    expect(
        DB::table('users')->orderBy('id')->pluck('username')->all()
    )->toBe(['staff', 'staff-2']);
});
