@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    @if (session('display_mode', 'mobile') !== 'desktop')
    <div>
        <header class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-black">Menu</h1>
                <p class="mt-1 text-xs text-muted">Daftar makanan & minuman yang tersedia</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('orders.create') }}" class="relative grid size-9 place-items-center rounded-full border border-ink/10 bg-card" aria-label="Keranjang">
                    🛒
                </a>
            </div>
        </header>

        <nav aria-label="Kategori menu" class="-mx-4 mt-5 flex gap-2 overflow-x-auto px-4 pb-1">
            <a href="{{ route('owner.products.index') }}" @class(['shrink-0 rounded-lg px-5 py-2.5 text-xs font-semibold', 'bg-brand text-white' => $selectedCategoryId === 0, 'border border-ink/10 bg-card' => $selectedCategoryId !== 0])>Semua</a>
            @foreach ($categories->take(3) as $category)
                <a href="{{ route('owner.products.index', ['category_id' => $category->id]) }}" @class(['shrink-0 rounded-lg px-5 py-2.5 text-xs font-semibold', 'bg-brand text-white' => $selectedCategoryId === $category->id, 'border border-ink/10 bg-card' => $selectedCategoryId !== $category->id])>{{ $category->name }}</a>
            @endforeach
        </nav>

        @error('product')
            <p role="alert" class="mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $message }}</p>
        @enderror

        @if ($products->isEmpty())
            <section class="mt-5 rounded-2xl bg-card p-8 text-center shadow-sm">
                <p class="text-3xl">🍽️</p>
                <h2 class="mt-3 font-bold">Belum ada produk</h2>
                <p class="mt-1 text-sm text-muted">Tambahkan menu baru untuk mulai menjual.</p>
            </section>
        @else
            <section class="mt-4 space-y-3">
                @foreach ($products as $product)
                    <article class="flex items-center gap-3 rounded-xl bg-card p-3 shadow-sm">
                        <div class="grid size-16 shrink-0 place-items-center rounded-lg bg-cream text-3xl" aria-hidden="true">
                            {{ str_contains(strtolower($product->category->name), 'minum') ? '🥤' : '🍽️' }}
                        </div>
                        <div class="min-w-0 grow">
                            <div class="flex items-center gap-2">
                                <h2 class="truncate text-sm font-bold">{{ $product->name }}</h2>
                                @unless ($product->is_active)
                                    <span class="shrink-0 rounded-full bg-cream px-2 py-0.5 text-[9px] font-bold text-muted">Nonaktif</span>
                                @endunless
                            </div>
                            <p class="mt-1 line-clamp-1 text-[10px] text-muted">{{ $product->category->name }}</p>
                            <p class="mt-1 text-xs font-black text-brand">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('owner.products.edit', $product) }}" class="shrink-0 rounded-lg border border-ink/15 px-3 py-2 text-[10px] font-semibold">Edit</a>
                    </article>
                @endforeach
            </section>
        @endif

        <a href="{{ route('owner.products.create') }}" class="mt-5 flex min-h-12 items-center justify-center rounded-xl bg-brand px-4 font-bold text-white shadow-sm">
            <span class="mr-2 text-lg" aria-hidden="true">＋</span>
            Tambah Menu Baru
        </a>

        <div class="mt-4">{{ $products->onEachSide(1)->links() }}</div>
    </div>

    @else
    <div>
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
    </div>
    @endif
@endsection
