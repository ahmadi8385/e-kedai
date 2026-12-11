<?php

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Console\Exception\CommandNotFoundException;

uses(RefreshDatabase::class);

it('creates an owner and cashier account and prints their credentials', function () {
    try {
        $exitCode = Artisan::call('app:create-test-accounts');
        $output = Artisan::output();
    } catch (CommandNotFoundException) {
        $exitCode = null;
        $output = '';
    }

    expect($exitCode)->toBe(0);

    $owner = User::query()->where('role', UserRole::Owner->value)->firstOrFail();
    $cashier = User::query()->where('role', UserRole::Cashier->value)->firstOrFail();

    $this->assertDatabaseCount('users', 2);
    expect($output)
        ->toContain($owner->username, $cashier->username)
        ->toContain('Owner password:', 'Cashier password:');
    expect($output)
        ->toContain('Owner username:', 'Cashier username:')
        ->not->toContain($owner->email, $cashier->email);

    preg_match('/Owner password: ([a-f0-9]{32})/', $output, $ownerPassword);
    preg_match('/Cashier password: ([a-f0-9]{32})/', $output, $cashierPassword);

    expect($ownerPassword)->toHaveKey(1);
    expect($cashierPassword)->toHaveKey(1);
    expect(Hash::check($ownerPassword[1], $owner->password))->toBeTrue();
    expect(Hash::check($cashierPassword[1], $cashier->password))->toBeTrue();
});

it('refuses to create test accounts in production', function () {
    app()['env'] = 'production';

    try {
        $exitCode = Artisan::call('app:create-test-accounts');
    } catch (CommandNotFoundException) {
        $exitCode = null;
    }

    expect($exitCode)->toBe(1);
    expect(Artisan::output())->toContain('only available in local or testing environments');
    $this->assertDatabaseCount('users', 0);
});
