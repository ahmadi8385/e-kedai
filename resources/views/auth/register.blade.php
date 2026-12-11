@extends('layouts.guest')

@section('title', 'Create account')

@section('content')
    <main class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-8">
        <section class="w-full max-w-lg rounded-3xl border border-ink/10 bg-card p-5 shadow-sm sm:p-8">
            <a href="{{ route('login') }}" class="flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-2xl bg-brand text-lg font-bold text-white">K</span>
                <span class="text-lg font-bold">Kedai Kita</span>
            </a>

            <div class="mt-8">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Staff access</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight">
                    {{ $hasOwner ? 'Request account access' : 'Set up the first owner' }}
                </h1>
                <p class="mt-2 leading-6 text-muted">
                    {{ $hasOwner ? 'An owner must approve your account before you can sign in.' : 'Enter the one-time setup code to create the first owner account.' }}
                </p>
            </div>

            @if ($errors->any())
                <div role="alert" class="mt-6 rounded-2xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf
                @if (! $hasOwner)
                    <div>
                        <label for="setup_code" class="mb-1.5 block text-sm font-semibold">One-time owner setup code</label>
                        <input id="setup_code" name="setup_code" type="password" required autocomplete="off" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                        @error('setup_code') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                @endif
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold">Full name</label>
                    <input id="name" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                    @error('name') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="username" class="mb-1.5 block text-sm font-semibold">Username</label>
                    <input id="username" name="username" value="{{ old('username') }}" required minlength="3" maxlength="30" autocomplete="username" autocapitalize="none" spellcheck="false" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                    @error('username') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                    @error('email') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold">Password</label>
                    <input id="password" name="password" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                    @error('password') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="12" autocomplete="new-password" class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                </div>
                <button type="submit" class="min-h-12 w-full rounded-xl bg-brand px-5 font-semibold text-white shadow-sm hover:bg-brand/90">
                    {{ $hasOwner ? 'Request account' : 'Create owner account' }}
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-muted">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">Sign in</a>
            </p>
        </section>
    </main>
@endsection
