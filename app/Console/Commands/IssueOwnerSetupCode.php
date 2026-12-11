<?php

namespace App\Console\Commands;

use App\Models\User;
use App\UserRole;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

#[Signature('app:issue-owner-setup-code')]
#[Description('Issue a one-time code to create the initial owner account')]
class IssueOwnerSetupCode extends Command
{
    public function handle(): int
    {
        if (User::query()->where('role', UserRole::Owner->value)->exists()) {
            $this->error('An owner account already exists.');

            return self::FAILURE;
        }

        $code = Str::random(48);
        $now = now();

        DB::transaction(function () use ($code, $now): void {
            DB::table('owner_setup_tokens')->delete();
            DB::table('owner_setup_tokens')->insert([
                'token_hash' => Hash::make($code),
                'expires_at' => $now->copy()->addHour(),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });

        $this->info('One-time owner setup code created. It expires in 60 minutes.');
        $this->line("Owner setup code: {$code}");

        return self::SUCCESS;
    }
}
