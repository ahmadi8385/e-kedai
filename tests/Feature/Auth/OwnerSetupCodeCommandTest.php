<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('issues a hashed setup code that expires after one hour', function () {
    $exitCode = Artisan::call('app:issue-owner-setup-code');
    $output = Artisan::output();

    expect($exitCode)->toBe(0);
    preg_match('/Owner setup code: ([A-Za-z0-9]+)/', $output, $matches);
    expect($matches)->toHaveKey(1);

    $storedCode = DB::table('owner_setup_tokens')->first();

    expect(Hash::check($matches[1], $storedCode->token_hash))->toBeTrue();
    expect($storedCode->token_hash)->not->toBe($matches[1]);
    expect(Carbon::parse($storedCode->expires_at)->between(
        now()->addMinutes(59),
        now()->addMinutes(61),
    ))->toBeTrue();
});

it('replaces an unused setup code when issuing another one', function () {
    Artisan::call('app:issue-owner-setup-code');
    preg_match('/Owner setup code: ([A-Za-z0-9]+)/', Artisan::output(), $firstCode);

    Artisan::call('app:issue-owner-setup-code');
    preg_match('/Owner setup code: ([A-Za-z0-9]+)/', Artisan::output(), $secondCode);

    $storedCode = DB::table('owner_setup_tokens')->first();

    expect($firstCode[1])->not->toBe($secondCode[1]);
    expect(Hash::check($firstCode[1], $storedCode->token_hash))->toBeFalse();
    expect(Hash::check($secondCode[1], $storedCode->token_hash))->toBeTrue();
    expect(DB::table('owner_setup_tokens')->count())->toBe(1);
});

it('refuses to issue a setup code after an owner account exists', function () {
    User::factory()->owner()->create();

    $exitCode = Artisan::call('app:issue-owner-setup-code');

    expect($exitCode)->toBe(1);
    expect(Artisan::output())->toContain('An owner account already exists');
    expect(DB::table('owner_setup_tokens')->count())->toBe(0);
});

it('invalidates an unused setup code when the owner is created through the cli', function () {
    Artisan::call('app:issue-owner-setup-code');

    $this->artisan('app:create-owner')
        ->expectsQuestion('Owner name', 'Shop Owner')
        ->expectsQuestion('Owner username', 'shopowner')
        ->expectsQuestion('Owner email', 'owner@example.test')
        ->expectsQuestion('Owner password', 'Owner-Safe-Password!42')
        ->expectsQuestion('Confirm owner password', 'Owner-Safe-Password!42')
        ->assertExitCode(0);

    expect(DB::table('owner_setup_tokens')->count())->toBe(0);
});
