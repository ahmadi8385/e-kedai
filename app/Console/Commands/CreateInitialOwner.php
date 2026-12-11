<?php

namespace App\Console\Commands;

use App\Models\User;
use App\UserRole;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

#[Signature('app:create-owner')]
#[Description('Securely create the initial owner account')]
class CreateInitialOwner extends Command
{
    public function handle(): int
    {
        if (User::query()->where('role', UserRole::Owner->value)->exists()) {
            $this->error('An owner account already exists.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Owner name'));
        $username = mb_strtolower(trim((string) $this->ask('Owner username')));
        $email = mb_strtolower(trim((string) $this->ask('Owner email')));
        $password = (string) $this->secret('Owner password');
        $passwordConfirmation = (string) $this->secret('Confirm owner password');

        $validator = Validator::make([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash:ascii', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $created = DB::transaction(function () use ($name, $username, $email, $password): bool {
            DB::table('owner_setup_tokens')->lockForUpdate()->first();

            if (User::query()->where('role', UserRole::Owner->value)->exists()) {
                return false;
            }

            User::query()->create([
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'role' => UserRole::Owner,
            ]);

            DB::table('owner_setup_tokens')->delete();

            return true;
        });

        if (! $created) {
            $this->error('An owner account already exists.');

            return self::FAILURE;
        }

        $this->info('Owner account created.');

        return self::SUCCESS;
    }
}
