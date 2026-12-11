<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\UserRole;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'hasOwner' => $this->hasActiveOwner(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => Str::lower(trim((string) $request->input('username'))),
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash:ascii', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'setup_code' => ['nullable', 'string', 'max:128'],
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $ownerExists = User::query()
                ->where('role', UserRole::Owner->value)
                ->where('status', 'active')
                ->lockForUpdate()
                ->exists();

            if ($ownerExists) {
                return User::query()->create([
                    'name' => $validated['name'],
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role' => UserRole::Cashier,
                    'status' => 'pending',
                ]);
            }

            $setupToken = DB::table('owner_setup_tokens')->lockForUpdate()->first();

            if (
                $setupToken === null
                || ! Carbon::parse($setupToken->expires_at)->isFuture()
                || ! Hash::check($validated['setup_code'] ?? '', $setupToken->token_hash)
            ) {
                throw ValidationException::withMessages([
                    'setup_code' => 'The owner setup code is invalid or has expired.',
                ]);
            }

            $owner = User::query()->create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => UserRole::Owner,
                'status' => 'active',
            ]);

            DB::table('owner_setup_tokens')->where('id', $setupToken->id)->delete();

            return $owner;
        });

        if ($user->isOwner()) {
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return redirect()->route('login')
            ->with('status', 'Account request submitted. An owner must approve it before you can sign in.');
    }

    private function hasActiveOwner(): bool
    {
        return User::query()
            ->where('role', UserRole::Owner->value)
            ->where('status', 'active')
            ->exists();
    }
}
