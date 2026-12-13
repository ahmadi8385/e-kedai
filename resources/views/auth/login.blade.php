@extends('layouts.guest')

@section('title', 'Staff sign in')

@section('content')
    <main class="grid min-h-screen bg-[#f7f7f7] lg:grid-cols-2 lg:bg-cream">
        <section class="relative hidden overflow-hidden bg-brand px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
            <div class="absolute -right-32 -top-20 size-96 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-48 -left-32 size-[32rem] rounded-full border border-white/10"></div>
            <a href="{{ route('login') }}" class="relative flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-2xl bg-white/15 text-xl font-bold">K</span>
                <span class="text-xl font-bold">Kedai Kita</span>
            </a>
            <div class="relative max-w-xl">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-white/70">A warm welcome</p>
                <h1 class="mt-5 text-5xl font-bold leading-tight">Your shop, in good hands.</h1>
                <p class="mt-5 max-w-md text-lg leading-8 text-white/75">A simple workspace for the people who make every day at the shop run smoothly.</p>
                <div class="mt-10 flex items-center gap-3">
                    <span class="size-2 rounded-full bg-[#f0bd83]"></span>
                    <span class="text-sm font-medium text-white/75">Private access for owners and cashiers</span>
                </div>
            </div>
            <p class="relative text-sm text-white/60">Good work starts with a good cup.</p>
        </section>

        <section class="flex items-center justify-center px-4 py-6 sm:px-8 sm:py-10 lg:px-12">
            <div class="w-full max-w-md rounded-2xl border border-ink/5 bg-card p-5 shadow-sm sm:p-8 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none">
                <a href="{{ route('login') }}" class="flex items-center gap-3 lg:hidden">
                    <span class="grid size-11 place-items-center rounded-2xl bg-brand text-lg font-bold text-white">K</span>
                    <span class="text-lg font-bold">Kedai Kita</span>
                </a>
                <div class="mt-7 lg:mt-0">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Staff sign in</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Welcome back</h2>
                    <p class="mt-3 leading-6 text-muted">Sign in to manage orders and your shop.</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mt-6 rounded-2xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                @if (session('status'))
                    <p role="status" class="mt-6 rounded-2xl border border-brand/20 bg-card px-4 py-3 text-sm font-medium text-brand">
                        {{ session('status') }}
                    </p>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-4">
                    @csrf
                    <div>
                        <label for="username" class="mb-1.5 block text-sm font-semibold">Username</label>
                        <input id="username" name="username" type="text" autocomplete="username" value="{{ old('username') }}" required autofocus autocapitalize="none" spellcheck="false" class="w-full rounded-xl border border-ink/15 bg-card px-4 py-3.5 outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/10">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="w-full rounded-xl border border-ink/15 bg-card px-4 py-3.5 outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/10">
                    </div>
                    <button type="submit" class="min-h-12 w-full rounded-xl bg-brand px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-brand/90 focus:outline-none focus:ring-4 focus:ring-brand/20">
                        Sign in
                    </button>
                </form>

                <p class="mt-5 text-center text-sm text-muted">
                    New here?
                    <a href="{{ route('register.create') }}" class="font-semibold text-brand hover:underline">Create account</a>
                </p>
                <p class="mt-6 text-center text-sm text-muted">For owner and cashier staff only.</p>
            </div>
        </section>
    </main>
@endsection
