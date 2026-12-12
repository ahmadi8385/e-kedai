@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="flex flex-col gap-5 rounded-3xl bg-card p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-8">
        <div>
            <p class="text-sm font-semibold text-muted">Halo, {{ auth()->user()->name }} 👋</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">Ringkasan hari ini</h1>
            <p class="mt-2 text-sm text-muted">Pantau pesanan dan menu kedai Anda.</p>
        </div>
        <a href="{{ route('orders.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-brand px-5 font-semibold text-white transition hover:bg-brand/90">
            + Buat pesanan
        </a>
    </section>

    <section aria-label="Ringkasan pesanan hari ini" class="mt-5 grid grid-cols-2 gap-3 sm:mt-6 sm:gap-4 lg:grid-cols-3">
        <article class="rounded-2xl border border-ink/10 bg-card p-4 sm:p-5">
            <p class="text-sm font-medium text-muted">Nilai pesanan</p>
            <p class="mt-2 text-xl font-bold sm:text-2xl">Rp {{ number_format($todayOrderValue, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-muted">Total pesanan hari ini</p>
        </article>
        <article class="rounded-2xl border border-ink/10 bg-card p-4 sm:p-5">
            <p class="text-sm font-medium text-muted">Jumlah pesanan</p>
            <p class="mt-2 text-xl font-bold sm:text-2xl">{{ $todayOrderCount }} pesanan</p>
            <p class="mt-1 text-xs text-muted">Dibuat hari ini</p>
        </article>
        <article class="col-span-2 rounded-2xl border border-ink/10 bg-card p-4 sm:p-5 lg:col-span-1">
            <p class="text-sm font-medium text-muted">Produk terlaris hari ini</p>
            @if ($bestSeller)
                <p class="mt-2 text-xl font-bold sm:text-2xl">{{ $bestSeller->product_name }}</p>
                <p class="mt-1 text-xs text-muted">{{ $bestSeller->quantity }} item terjual</p>
            @else
                <p class="mt-2 font-semibold">Belum ada produk terlaris hari ini</p>
                <p class="mt-1 text-xs text-muted">Produk akan muncul setelah ada pesanan.</p>
            @endif
        </article>
    </section>

    <div class="mt-5 grid gap-5 lg:mt-6 lg:grid-cols-[0.8fr_1.2fr]">
        <section class="rounded-2xl border border-ink/10 bg-card p-4 sm:p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold">Menu kedai</h2>
                    <p class="mt-1 text-sm text-muted">Kelola produk dan kategori.</p>
                </div>
                <a href="{{ route('owner.products.index') }}" class="shrink-0 rounded-xl border border-ink/15 px-3 py-2 text-sm font-semibold text-brand hover:bg-cream">Kelola menu</a>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-3">
                <a href="{{ route('owner.products.index') }}" class="rounded-xl bg-cream/70 p-3 text-sm font-semibold hover:bg-cream">Produk <span aria-hidden="true">→</span></a>
                <a href="{{ route('owner.categories.index') }}" class="rounded-xl bg-cream/70 p-3 text-sm font-semibold hover:bg-cream">Kategori <span aria-hidden="true">→</span></a>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-ink/10 bg-card">
            <div class="flex items-center justify-between gap-3 px-4 py-4 sm:px-5">
                <div>
                    <h2 class="font-bold">Pesanan terbaru</h2>
                    <p class="mt-1 text-sm text-muted">Lima pesanan terakhir dari semua tanggal.</p>
                </div>
                <a href="{{ route('orders.index') }}" class="shrink-0 text-sm font-semibold text-brand hover:underline">Lihat semua</a>
            </div>
            @if ($recentOrders->isEmpty())
                <p class="border-t border-ink/10 px-4 py-6 text-center text-sm text-muted sm:px-5">Belum ada pesanan hari ini</p>
            @else
                <div class="divide-y divide-ink/10 border-t border-ink/10">
                    @foreach ($recentOrders as $order)
                        <a href="{{ route('orders.show', $order) }}" class="flex items-center justify-between gap-3 px-4 py-3 transition hover:bg-cream/50 sm:px-5">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-semibold">Pesanan #{{ $order->id }}</span>
                                <span class="mt-1 block text-xs text-muted">{{ $order->user->name }} · {{ $order->created_at->format('d M, H:i') }}</span>
                            </span>
                            <span class="shrink-0 text-sm font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
