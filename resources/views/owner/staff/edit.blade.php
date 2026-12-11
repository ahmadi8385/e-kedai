@extends('layouts.app')

@section('title', 'Edit cashier')

@section('content')
    <div class="max-w-2xl">
        <a href="{{ route('owner.staff.index') }}" class="text-sm font-semibold text-brand hover:underline">← Staff accounts</a>
        <div class="mt-4">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Shop access</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Edit cashier</h1>
            <p class="mt-2 text-muted">Leave the password blank to keep it unchanged.</p>
        </div>

        <form method="POST" action="{{ route('owner.staff.update', $staff) }}" class="mt-6 space-y-5 rounded-3xl border border-ink/10 bg-card p-5 shadow-sm sm:p-7">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold">Full name</label>
                <input id="name" name="name" value="{{ old('name', $staff->name) }}" required maxlength="255" autocomplete="name" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                @error('name') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="username" class="mb-1.5 block text-sm font-semibold">Username</label>
                <input id="username" name="username" value="{{ old('username', $staff->username) }}" required minlength="3" maxlength="30" autocomplete="off" autocapitalize="none" spellcheck="false" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                @error('username') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="mb-1.5 block text-sm font-semibold">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email', $staff->email) }}" required maxlength="255" autocomplete="email" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                @error('email') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold">New password <span class="font-normal text-muted">(optional)</span></label>
                <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                @error('password') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
            </div>
            <button type="submit" class="min-h-12 w-full rounded-xl bg-brand px-5 font-semibold text-white shadow-sm hover:bg-brand/90">Save changes</button>
        </form>
    </div>
@endsection
