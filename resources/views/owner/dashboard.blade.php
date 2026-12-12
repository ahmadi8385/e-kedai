@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @if (session('display_mode', 'mobile') !== 'desktop')
    <div>
        <header class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-brand">Hai, {{ auth()->user()->name }} 👋</p>
                <p class="mt-1 text-xs text-muted">Mau pesan menu favoritmu hari ini?</p>
            </div>
            <a href="{{ route('profile') }}" class="relative grid size-9 place-items-center rounded-full border border-ink/10 bg-card text-lg" aria-label="Notifikasi">
                🔔
            </a>
        </header>

        <form method="GET" action="{{ route('owner.dashboard') }}" class="mt-4 flex min-h-12 items-center gap-3 rounded-xl border border-ink/10 bg-card px-4 shadow-[0_2px_10px_rgba(48,36,29,0.03)]">
            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-muted" stroke-width="1.8"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
            <span class="sr-only">Cari menu</span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari menu favoritmu..." class="min-w-0 grow border-0 bg-transparent text-sm outline-none placeholder:text-muted">
            <button type="submit" class="grid size-8 place-items-center" aria-label="Cari">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-muted" stroke-width="1.8"><path d="M4 7h16M7 12h10M10 17h4"/></svg>
            </button>
        </form>

        <section class="relative mt-4 min-h-44 overflow-hidden rounded-2xl bg-gradient-to-r from-[#b8a58f] to-[#d9cbb9] p-5 text-ink">
            <div class="relative z-10 max-w-[58%]">
                <span class="rounded-full bg-white/90 px-2 py-1 text-[10px] font-bold uppercase text-brand">Spesial hari ini</span>
                <h1 class="mt-3 text-xl font-black leading-tight">
                    {{ $bestSeller ? $bestSeller->product_name : 'Menu hari ini' }}
                </h1>
                <p class="mt-2 text-xs text-muted">
                    {{ $bestSeller ? $bestSeller->quantity.' item terjual hari ini' : 'Belum ada menu terlaris hari ini' }}
                </p>
                <a href="{{ route('orders.create') }}" class="mt-4 inline-flex rounded-lg bg-ink px-3 py-2 text-xs font-bold text-white">Pesan Sekarang</a>
            </div>
            <div class="absolute bottom-[-18px] right-[-8px] grid size-36 place-items-center rounded-full bg-white/25 text-[72px]" aria-hidden="true">🥤</div>
        </section>

        <section class="mt-5">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-bold">Menu Paling Laris</h2>
                <a href="{{ route('owner.products.index') }}" class="text-xs font-semibold text-muted">Lihat Semua ›</a>
            </div>
            <div class="-mx-4 mt-3 flex gap-3 overflow-x-auto px-4 pb-1">
                @forelse ($popularProducts as $index => $product)
                    <article class="w-28 shrink-0 rounded-xl border border-ink/5 bg-card p-2 shadow-sm">
                        <div class="relative grid h-20 place-items-center overflow-hidden rounded-lg bg-cream text-4xl">
                            <span aria-hidden="true">{{ $index % 2 === 0 ? '🍽️' : '🥤' }}</span>
                            <span class="absolute left-1.5 top-1.5 grid size-5 place-items-center rounded-full bg-brand text-[10px] font-bold text-white">{{ $index + 1 }}</span>
                        </div>
                        <h3 class="mt-2 line-clamp-2 min-h-8 text-xs font-bold">{{ $product->name }}</h3>
                        <p class="mt-1 text-[11px] font-bold text-brand">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <p class="mt-1 text-[10px] text-muted">{{ (int) ($product->order_items_sum_quantity ?? 0) }} terjual</p>
                    </article>
                @empty
                    <p class="text-sm text-muted">Belum ada produk aktif.</p>
                @endforelse
            </div>
        </section>

        <section class="mt-5">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-bold">Kategori</h2>
                <a href="{{ route('owner.categories.index') }}" class="text-xs font-semibold text-muted">Lihat Semua ›</a>
            </div>
            <div class="mt-3 grid grid-cols-4 gap-2">
                <a href="{{ route('owner.products.index') }}" class="flex flex-col items-center gap-2 rounded-xl bg-card p-3 text-[10px] font-semibold">
                    <span class="text-xl">▦</span>
                    Semua
                </a>
                @foreach ($categories->take(3) as $category)
                    <a href="{{ route('owner.products.index', ['category_id' => $category->id]) }}" class="flex flex-col items-center gap-2 rounded-xl bg-card p-3 text-center text-[10px] font-semibold">
                        <span class="text-xl">{{ str_contains(strtolower($category->name), 'minum') ? '🥤' : (str_contains(strtolower($category->name), 'makan') ? '🍴' : '📦') }}</span>
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </section>

        <section class="mt-5">
            <h2 class="font-bold">Pesanan Terakhir</h2>
            @if ($recentOrders->isNotEmpty())
                @foreach ($recentOrders->take(1) as $order)
                    <a href="{{ route('orders.show', $order) }}" class="mt-3 flex items-center gap-3 rounded-xl bg-card p-3 shadow-sm">
                        <span class="grid size-12 place-items-center rounded-lg bg-cream text-2xl">🥤</span>
                        <span class="min-w-0 grow">
                            <span class="block truncate text-xs font-bold">Pesanan #{{ $order->id }}</span>
                            <span class="mt-1 block text-[10px] text-muted">{{ $order->created_at->format('d M, H:i') }} · {{ $order->user->name }}</span>
                            <span class="mt-1 block text-[10px] text-muted">Lihat detail pesanan</span>
                        </span>
                        <span class="text-right">
                            <span class="block rounded-full bg-cream px-2 py-1 text-[9px] font-bold text-brand">Pesanan</span>
                            <span class="mt-1 block text-xs font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </span>
                    </a>
                @endforeach
            @else
                <p class="mt-3 rounded-xl bg-card p-4 text-sm text-muted">Belum ada pesanan hari ini.</p>
            @endif
        </section>
    </div>

    @else
    <div>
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
    </div>
    @endif
@endsection
