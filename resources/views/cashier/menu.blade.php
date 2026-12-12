@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    <header>
        <p class="text-sm font-semibold text-brand">Pilih menu</p>
        <h1 class="mt-1 text-2xl font-black">Menu Kedai</h1>
        <p class="mt-1 text-sm text-muted">Pilih satu atau beberapa produk untuk Pesanan.</p>
    </header>

    @if ($hasUnavailableProductSelection)
        <p role="status" class="mt-4 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            Some selected menu items are no longer available and were removed from your selection.
        </p>
    @endif

    @if ($errors->any())
        <div role="alert" class="mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="font-semibold">Periksa pilihan menu.</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($products->isEmpty())
        <section class="mt-5 rounded-2xl bg-card p-8 text-center shadow-sm">
            <p class="text-3xl" aria-hidden="true">🍽️</p>
            <h2 class="mt-3 font-bold">Belum ada menu aktif</h2>
            <p class="mt-1 text-sm text-muted">Minta pemilik mengaktifkan produk untuk mulai membuat Pesanan.</p>
        </section>
    @else
        <form method="GET" action="{{ route('orders.create') }}" class="mt-4 pb-20" data-menu-selection>
            <nav aria-label="Kategori menu" class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-2">
                <button type="button" data-category-filter="all" data-active="true" aria-pressed="true" class="shrink-0 rounded-full border border-ink/10 bg-card px-4 py-2 text-xs font-semibold text-muted data-[active=true]:border-brand data-[active=true]:bg-brand data-[active=true]:text-white">
                    Semua
                </button>
                @foreach ($categories as $category)
                    <button type="button" data-category-filter="{{ $category->id }}" data-active="false" aria-pressed="false" class="shrink-0 rounded-full border border-ink/10 bg-card px-4 py-2 text-xs font-semibold text-muted data-[active=true]:border-brand data-[active=true]:bg-brand data-[active=true]:text-white">
                        {{ $category->name }}
                    </button>
                @endforeach
            </nav>

            <section aria-label="Produk tersedia" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($products as $product)
                    <label data-menu-card data-category-id="{{ $product->category_id }}" class="relative block cursor-pointer">
                        <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" class="peer sr-only" data-menu-product @checked(in_array($product->id, $selectedProductIds, true))>
                        <span class="absolute right-2 top-2 z-10 hidden size-6 place-items-center rounded-full bg-brand text-sm font-bold text-white peer-checked:grid" aria-hidden="true">✓</span>
                        <div class="h-full overflow-hidden rounded-2xl border border-ink/10 bg-card p-2 shadow-sm transition peer-checked:border-brand peer-checked:bg-brand/5 peer-focus-visible:ring-2 peer-focus-visible:ring-brand">
                            <div class="grid aspect-[4/3] place-items-center rounded-xl bg-cream text-center" role="img" aria-label="Product photo placeholder">
                                <span>
                                    <span class="block text-4xl" aria-hidden="true">🍽️</span>
                                    <span class="mt-1 block text-[9px] font-medium text-muted">Photo not available</span>
                                </span>
                            </div>
                            <span class="mt-3 block min-h-10 text-sm font-bold leading-snug">{{ $product->name }}</span>
                            <span class="mt-1 block truncate text-[11px] text-muted">{{ $product->category->name }}</span>
                            <span class="mt-2 block text-sm font-black text-brand">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                    </label>
                @endforeach
            </section>

            <div class="fixed inset-x-0 bottom-[calc(4.5rem+env(safe-area-inset-bottom))] z-30 mx-auto w-full max-w-md px-4">
                <button type="submit" data-selection-submit class="flex min-h-14 w-full items-center justify-between gap-3 rounded-2xl bg-brand px-5 font-bold text-white shadow-lg transition hover:bg-brand/90 disabled:cursor-not-allowed disabled:opacity-60">
                    <span><span data-selected-count aria-live="polite">{{ count($selectedProductIds) }}</span> menu dipilih</span>
                    <span>Review Pesanan <span aria-hidden="true">›</span></span>
                </button>
            </div>
        </form>
    @endif
@endsection
