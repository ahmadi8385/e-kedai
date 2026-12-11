@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Menu setup</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Products</h1>
            <p class="mt-2 text-muted">Manage the items cashiers can add to new orders.</p>
        </div>
        <a href="{{ route('owner.products.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-2xl bg-brand px-5 py-3 font-semibold text-white shadow-sm hover:bg-brand/90">Add product</a>
    </div>

    @error('product')
        <p role="alert" class="mt-6 rounded-2xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $message }}</p>
    @enderror

    @if ($products->isEmpty())
        <section class="mt-8 rounded-3xl border border-ink/10 bg-card p-8 text-center">
            <h2 class="text-xl font-bold">No products yet</h2>
            <p class="mt-2 text-muted">Add a product to start building the shop menu.</p>
        </section>
    @else
        <section class="mt-8 divide-y divide-ink/10 overflow-hidden rounded-3xl border border-ink/10 bg-card shadow-sm">
            @foreach ($products as $product)
                <article class="flex flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-bold">{{ $product->name }}</h2>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-cream text-muted' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span>
                        </div>
                        <p class="mt-1 text-sm text-muted">{{ $product->category->name }} · Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('owner.products.edit', $product) }}" class="inline-flex min-h-10 items-center rounded-xl border border-ink/15 px-3 text-sm font-semibold hover:bg-cream">Edit</a>
                        <form method="POST" action="{{ route('owner.products.destroy', $product) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="min-h-10 rounded-xl border border-red-200 px-3 text-sm font-semibold text-red-700 hover:bg-red-50">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
            <div class="px-4 py-3 sm:px-6">{{ $products->links() }}</div>
        </section>
    @endif
@endsection
