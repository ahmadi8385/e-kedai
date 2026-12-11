<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Staff workspace') · Kedai Kita</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-cream text-ink antialiased">
        <header class="border-b border-ink/10 bg-card">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between gap-4">
                    <a href="{{ auth()->user()->isOwner() ? route('owner.dashboard') : route('orders.index') }}" class="flex items-center gap-3">
                        <span class="grid size-11 place-items-center rounded-2xl bg-brand text-lg font-bold text-white">K</span>
                        <span>
                            <span class="block text-lg font-bold leading-tight">Kedai Kita</span>
                            <span class="text-xs font-medium uppercase tracking-[0.18em] text-muted">Staff workspace</span>
                        </span>
                    </a>
                    <div class="flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                            <p class="text-xs capitalize text-muted">{{ auth()->user()->role->value }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-xl border border-ink/15 px-3 py-2 text-sm font-semibold transition hover:bg-cream">
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>

                <nav aria-label="Main navigation" class="-mx-1 flex gap-2 overflow-x-auto pb-1">
                    <a href="{{ route('orders.index') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Orders</a>
                    @can('manage-shop')
                        <a href="{{ route('owner.products.index') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Products</a>
                        <a href="{{ route('owner.categories.index') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Categories</a>
                        <a href="{{ route('owner.staff.index') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Staff</a>
                        <a href="{{ route('owner.account-requests.index') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Account requests</a>
                        <a href="{{ route('owner.password.edit') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Change password</a>
                    @endcan
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            @if (session('status'))
                <div role="status" class="mb-6 rounded-2xl border border-brand/20 bg-card px-4 py-3 text-sm font-medium text-brand">
                    {{ session('status') }}
                </div>
            @endif
            @yield('content')
        </main>
    </body>
</html>
