@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div>
            <p class="text-sm font-semibold text-muted">Akun dan pengaturan</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">Profil</h1>
            <p class="mt-2 text-sm text-muted">Informasi akun dan pintasan ruang kerja Anda.</p>
        </div>

        <section class="mt-5 flex items-center gap-4 rounded-2xl border border-ink/10 bg-card p-4 shadow-sm sm:p-5">
            <span class="grid size-14 shrink-0 place-items-center rounded-full bg-brand text-xl font-bold text-white" aria-hidden="true">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <h2 class="truncate font-bold">{{ auth()->user()->name }}</h2>
                <p class="mt-1 truncate text-sm text-muted">{{ auth()->user()->email }}</p>
                <span class="mt-2 inline-flex rounded-full bg-cream px-2.5 py-1 text-xs font-semibold capitalize text-brand">
                    {{ auth()->user()->isOwner() ? 'Pemilik' : 'Kasir' }}
                </span>
            </div>
        </section>

        <section class="mt-6">
            <h2 class="text-sm font-bold uppercase tracking-wide text-muted">Aktivitas</h2>
            <a href="{{ route('orders.index') }}" class="mt-3 flex items-center justify-between gap-4 rounded-xl border border-ink/10 bg-card px-4 py-4 transition hover:bg-cream/50">
                <span>
                    <span class="block font-semibold">Riwayat pesanan</span>
                    <span class="mt-1 block text-sm text-muted">Lihat pesanan yang tercatat di kedai.</span>
                </span>
                <span class="text-lg text-muted" aria-hidden="true">›</span>
            </a>
        </section>

        @if (auth()->user()->isOwner())
            <section class="mt-6">
                <h2 class="text-sm font-bold uppercase tracking-wide text-muted">Kelola usaha</h2>
                <div class="mt-3 divide-y divide-ink/10 overflow-hidden rounded-xl border border-ink/10 bg-card">
                    <a href="{{ route('owner.products.index') }}" class="flex items-center justify-between gap-4 px-4 py-4 transition hover:bg-cream/50">
                        <span>
                            <span class="block font-semibold">Produk</span>
                            <span class="mt-1 block text-sm text-muted">Atur nama, harga, dan ketersediaan menu.</span>
                        </span>
                        <span class="text-lg text-muted" aria-hidden="true">›</span>
                    </a>
                    <a href="{{ route('owner.categories.index') }}" class="flex items-center justify-between gap-4 px-4 py-4 transition hover:bg-cream/50">
                        <span>
                            <span class="block font-semibold">Kategori</span>
                            <span class="mt-1 block text-sm text-muted">Kelompokkan produk kedai.</span>
                        </span>
                        <span class="text-lg text-muted" aria-hidden="true">›</span>
                    </a>
                    <a href="{{ route('owner.staff.index') }}" class="flex items-center justify-between gap-4 px-4 py-4 transition hover:bg-cream/50">
                        <span>
                            <span class="block font-semibold">Manajemen staf</span>
                            <span class="mt-1 block text-sm text-muted">Kelola akun kasir kedai.</span>
                        </span>
                        <span class="text-lg text-muted" aria-hidden="true">›</span>
                    </a>
                    <a href="{{ route('owner.account-requests.index') }}" class="flex items-center justify-between gap-4 px-4 py-4 transition hover:bg-cream/50">
                        <span>
                            <span class="block font-semibold">Permintaan akun</span>
                            <span class="mt-1 block text-sm text-muted">Tinjau permintaan akses akun.</span>
                        </span>
                        <span class="text-lg text-muted" aria-hidden="true">›</span>
                    </a>
                    <a href="{{ route('owner.password.edit') }}" class="flex items-center justify-between gap-4 px-4 py-4 transition hover:bg-cream/50">
                        <span>
                            <span class="block font-semibold">Ubah kata sandi</span>
                            <span class="mt-1 block text-sm text-muted">Perbarui kata sandi akun.</span>
                        </span>
                        <span class="text-lg text-muted" aria-hidden="true">›</span>
                    </a>
                </div>
            </section>
        @endif
    </div>
@endsection
