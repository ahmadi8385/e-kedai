@extends('layouts.app')

@section('title', 'Change password')

@section('content')
    <div class="max-w-2xl">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Account security</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight">Change your password</h1>
        <p class="mt-2 text-muted">Confirm your current password before choosing a new one.</p>

        <form method="POST" action="{{ route('owner.password.update') }}" class="mt-6 space-y-5 rounded-3xl border border-ink/10 bg-card p-5 shadow-sm sm:p-7">
            @csrf
            @method('PUT')
            <div>
                <label for="current_password" class="mb-1.5 block text-sm font-semibold">Current password</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                @error('current_password') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold">New password</label>
                <input id="password" name="password" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                @error('password') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
            </div>
            <button type="submit" class="min-h-12 w-full rounded-xl bg-brand px-5 font-semibold text-white shadow-sm hover:bg-brand/90">Update password</button>
        </form>
    </div>
@endsection
