@extends('layouts.app')

@section('title', 'Owner workspace')

@section('content')
    <section class="overflow-hidden rounded-[2rem] bg-brand px-6 py-8 text-white sm:px-10 sm:py-12">
        <div class="max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-white/70">Owner workspace</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-5xl">Good day, {{ auth()->user()->name }}.</h1>
            <p class="mt-4 max-w-xl leading-7 text-white/75">Keep the menu fresh, stay on top of orders, and manage the people behind the counter.</p>
            <a href="{{ route('orders.create') }}" class="mt-7 inline-flex min-h-12 items-center rounded-xl bg-white px-5 font-semibold text-brand transition hover:bg-cream">Create an order</a>
        </div>
    </section>

    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('orders.index') }}" class="group rounded-3xl border border-ink/10 bg-card p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <span class="grid size-11 place-items-center rounded-2xl bg-cream text-xl">🧾</span>
            <h2 class="mt-5 text-lg font-bold">Orders</h2>
            <p class="mt-1 text-sm leading-6 text-muted">Review sales and update an order when needed.</p>
            <span class="mt-5 inline-block text-sm font-semibold text-brand">Open orders →</span>
        </a>
        <a href="{{ route('owner.products.index') }}" class="group rounded-3xl border border-ink/10 bg-card p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <span class="grid size-11 place-items-center rounded-2xl bg-cream text-xl">☕</span>
            <h2 class="mt-5 text-lg font-bold">Products</h2>
            <p class="mt-1 text-sm leading-6 text-muted">Keep product names, prices, and availability current.</p>
            <span class="mt-5 inline-block text-sm font-semibold text-brand">Manage products →</span>
        </a>
        <a href="{{ route('owner.categories.index') }}" class="group rounded-3xl border border-ink/10 bg-card p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <span class="grid size-11 place-items-center rounded-2xl bg-cream text-xl">▤</span>
            <h2 class="mt-5 text-lg font-bold">Categories</h2>
            <p class="mt-1 text-sm leading-6 text-muted">Organize the items on your shop menu.</p>
            <span class="mt-5 inline-block text-sm font-semibold text-brand">Manage categories →</span>
        </a>
        <a href="{{ route('owner.staff.index') }}" class="group rounded-3xl border border-ink/10 bg-card p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <span class="grid size-11 place-items-center rounded-2xl bg-cream text-xl">♙</span>
            <h2 class="mt-5 text-lg font-bold">Staff</h2>
            <p class="mt-1 text-sm leading-6 text-muted">Create cashier logins and reset passwords.</p>
            <span class="mt-5 inline-block text-sm font-semibold text-brand">Manage staff →</span>
        </a>
    </section>
@endsection
