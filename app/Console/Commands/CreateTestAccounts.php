<?php

namespace App\Console\Commands;

use App\Models\User;
use App\UserRole;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:create-test-accounts')]
#[Description('Create local-only owner and cashier test accounts')]
class CreateTestAccounts extends Command
{
    public function handle(): int
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->error('Test accounts are only available in local or testing environments.');

            return self::FAILURE;
        }

        $emailSuffix = bin2hex(random_bytes(6));
        $ownerUsername = "test_owner_{$emailSuffix}";
        $cashierUsername = "test_cashier_{$emailSuffix}";
        $ownerEmail = "test-owner-{$emailSuffix}@example.test";
        $cashierEmail = "test-cashier-{$emailSuffix}@example.test";
        $ownerPassword = bin2hex(random_bytes(16));
        $cashierPassword = bin2hex(random_bytes(16));

        DB::transaction(function () use ($ownerUsername, $cashierUsername, $ownerEmail, $cashierEmail, $ownerPassword, $cashierPassword): void {
            User::query()->create([
                'name' => 'Test Owner',
                'username' => $ownerUsername,
                'email' => $ownerEmail,
                'password' => $ownerPassword,
                'role' => UserRole::Owner,
            ]);

            User::query()->create([
                'name' => 'Test Cashier',
                'username' => $cashierUsername,
                'email' => $cashierEmail,
                'password' => $cashierPassword,
                'role' => UserRole::Cashier,
            ]);
        });

        $this->info('Local test accounts created. Store these credentials securely:');
        $this->line("Owner username: {$ownerUsername}");
        $this->line("Owner password: {$ownerPassword}");
        $this->line("Cashier username: {$cashierUsername}");
        $this->line("Cashier password: {$cashierPassword}");

        return self::SUCCESS;
    }
}
