@extends('layouts.app')

@section('title', 'Review Pesanan')

@section('content')
    <a href="{{ route('cashier.menu', ['product_ids' => $products->pluck('id')->all()]) }}" class="text-sm font-semibold text-brand hover:underline">← Ubah pilihan menu</a>

    <header class="mt-4">
        <p class="text-sm font-semibold text-brand">Periksa pilihanmu</p>
        <h1 class="mt-1 text-2xl font-black">Review Pesanan</h1>
        <p class="mt-1 text-sm text-muted">{{ $products->count() }} produk · satu item per produk</p>
    </header>

    <form method="POST" action="{{ route('orders.store') }}" class="mt-5 space-y-4">
        @csrf
        <section aria-label="Produk dalam Pesanan" class="space-y-3">
            @foreach ($products as $index => $product)
                <article class="flex items-center gap-3 rounded-2xl border border-ink/10 bg-card p-3 shadow-sm">
                    <div class="grid size-16 shrink-0 place-items-center rounded-xl bg-cream text-center" role="img" aria-label="Product photo placeholder">
                        <span>
                            <span class="block text-2xl" aria-hidden="true">🍽️</span>
                            <span class="block text-[8px] font-medium leading-tight text-muted">Photo not available</span>
                        </span>
                    </div>
                    <div class="min-w-0 grow">
                        <h2 class="truncate text-sm font-bold">{{ $product->name }}</h2>
                        <p class="mt-1 text-xs text-muted">{{ $product->category->name }}</p>
                        <p class="mt-1 text-sm font-black text-brand">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                    <span class="shrink-0 rounded-full bg-cream px-2.5 py-1 text-xs font-bold text-brand">1</span>
                    <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $product->id }}">
                    <input type="hidden" name="items[{{ $index }}][quantity]" value="1">
                </article>
            @endforeach
        </section>

        <div class="flex items-center justify-between rounded-2xl bg-card px-4 py-4">
            <span class="font-semibold">Total</span>
            <span class="text-lg font-black text-brand">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>

        <button type="submit" class="min-h-12 w-full rounded-xl bg-brand px-5 font-bold text-white shadow-sm transition hover:bg-brand/90">
            Buat Pesanan
        </button>
    </form>
@endsection
