@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    @if (session('display_mode', 'mobile') !== 'desktop')
    <div>
        <header class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-black">Profil</h1>
                <p class="mt-1 text-xs text-muted">Kelola dan pantau usaha kesagian Anda 👋</p>
            </div>
            @if (auth()->user()->isOwner())
                <a href="{{ route('owner.password.edit') }}" class="grid size-9 place-items-center rounded-full border border-ink/10 bg-card" aria-label="Pengaturan">
                    ⚙
                </a>
            @endif
        </header>

        <section class="mt-5 rounded-xl bg-card p-4 shadow-sm">
            <h2 class="text-xs font-bold">Tampilan Situs</h2>
            <p class="mt-1 text-[10px] text-muted">Saat ini menggunakan tampilan ponsel.</p>
            <form method="POST" action="{{ route('display-mode') }}" class="mt-3">
                @csrf
                <input type="hidden" name="mode" value="desktop">
                <button type="submit" class="min-h-10 w-full rounded-lg border border-ink/15 text-xs font-bold">
                    Gunakan Situs Desktop
                </button>
            </form>
        </section>

        <div class="mt-5 flex items-center gap-3 rounded-2xl bg-card p-4 shadow-sm">
            <span class="grid size-14 shrink-0 place-items-center rounded-full bg-ink text-xs font-black text-white" aria-hidden="true">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </span>
            <span class="min-w-0 grow">
                <span class="block truncate text-sm font-black">{{ auth()->user()->name }}</span>
                <span class="mt-1 block truncate text-[11px] text-muted">{{ auth()->user()->email }}</span>
                <span class="mt-1 block text-[10px] text-brand">Pantau dan kelola</span>
            </span>
            @if (auth()->user()->isOwner())
                <a href="{{ route('owner.password.edit') }}" class="text-lg text-brand" aria-label="Ubah kata sandi">›</a>
            @endif
        </div>

        @if (auth()->user()->isOwner())
            <section class="mt-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold">Ringkasan Hari Ini</h2>
                    <a href="{{ route('owner.dashboard') }}" class="text-[10px] font-semibold text-muted">Lihat Detail ›</a>
                </div>
                <div class="mt-3 grid grid-cols-3 gap-2">
                    <article class="rounded-xl bg-card p-3 shadow-sm">
                        <div class="flex items-center gap-2">
                            <span class="grid size-7 place-items-center rounded-md bg-green-100 text-green-600">↗</span>
                            <span class="text-[10px] text-muted">Pemasukan</span>
                        </div>
                        <p class="mt-2 text-xs font-black">Rp {{ number_format($todayOrderValue, 0, ',', '.') }}</p>
                        <p class="mt-1 text-[9px] text-muted">Hari ini</p>
                    </article>
                    <article class="rounded-xl bg-card p-3 shadow-sm">
                        <div class="flex items-center gap-2">
                            <span class="grid size-7 place-items-center rounded-md bg-blue-100 text-blue-600">◫</span>
                            <span class="text-[10px] text-muted">Pesanan</span>
                        </div>
                        <p class="mt-2 text-sm font-black">{{ $todayOrderCount }}</p>
                        <p class="mt-1 text-[9px] text-muted">Hari ini</p>
                    </article>
                    <article class="rounded-xl bg-card p-3 shadow-sm">
                        <div class="flex items-center gap-2">
                            <span class="grid size-7 place-items-center rounded-md bg-orange-100 text-orange-600">⌂</span>
                            <span class="text-[10px] text-muted">Menu Aktif</span>
                        </div>
                        <p class="mt-2 text-sm font-black">{{ $activeProductCount }}</p>
                        <p class="mt-1 text-[9px] text-muted">Tersedia</p>
                    </article>
                </div>
            </section>

            <section class="mt-5">
                <h2 class="text-sm font-bold">Kelola Usaha</h2>
                <div class="mt-3 divide-y divide-ink/5 rounded-xl bg-card px-4 shadow-sm">
                    <a href="{{ route('owner.products.index') }}" class="flex items-center gap-3 py-3.5">
                        <span class="grid size-8 place-items-center rounded-lg bg-green-100 text-green-700">▣</span>
                        <span class="grow">
                            <span class="block text-xs font-semibold">Manajemen</span>
                            <span class="mt-1 block text-[9px] text-muted">Kelola dan pantau menu kedai.</span>
                        </span>
                        <span class="text-lg text-muted">›</span>
                    </a>
                    <a href="{{ route('owner.categories.index') }}" class="flex items-center gap-3 py-3.5">
                        <span class="grid size-8 place-items-center rounded-lg bg-red-100 text-red-600">↶</span>
                        <span class="grow">
                            <span class="block text-xs font-semibold">Kategori Menu</span>
                            <span class="mt-1 block text-[9px] text-muted">Kelola kategori makanan dan minuman.</span>
                        </span>
                        <span class="text-lg text-muted">›</span>
                    </a>
                    <a href="{{ route('owner.staff.index') }}" class="flex items-center gap-3 py-3.5">
                        <span class="grid size-8 place-items-center rounded-lg bg-orange-100 text-orange-600">♙</span>
                        <span class="grow">
                            <span class="block text-xs font-semibold">Manajemen Staf</span>
                            <span class="mt-1 block text-[9px] text-muted">Kelola akun kasir kedai.</span>
                        </span>
                        <span class="text-lg text-muted">›</span>
                    </a>
                    <a href="{{ route('owner.account-requests.index') }}" class="flex items-center gap-3 py-3.5">
                        <span class="grid size-8 place-items-center rounded-lg bg-blue-100 text-blue-600">▤</span>
                        <span class="grow">
                            <span class="block text-xs font-semibold">Permintaan Akun</span>
                            <span class="mt-1 block text-[9px] text-muted">Tinjau permintaan akses akun.</span>
                        </span>
                        <span class="text-lg text-muted">›</span>
                    </a>
                </div>
            </section>
        @endif

        <section class="mt-5">
            <h2 class="text-sm font-bold">Lainnya</h2>
            <div class="mt-3 divide-y divide-ink/5 rounded-xl bg-card px-4 shadow-sm">
                @if (auth()->user()->isOwner())
                    <a href="{{ route('owner.password.edit') }}" class="flex items-center gap-3 py-3.5">
                        <span class="grid size-8 place-items-center rounded-lg bg-indigo-100 text-indigo-600">🔒</span>
                        <span class="grow text-xs font-semibold">Keamanan & Kata Sandi</span>
                        <span class="text-lg text-muted">›</span>
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 py-3.5 text-left">
                        <span class="grid size-8 place-items-center rounded-lg bg-red-100 text-red-600">↪</span>
                        <span class="grow text-xs font-semibold text-red-700">Keluar</span>
                    </button>
                </form>
            </div>
        </section>
    </div>

    @else
    <div>
        <div class="mb-5 flex items-center justify-between rounded-xl border border-ink/10 bg-card px-4 py-3">
            <div>
                <p class="text-xs font-bold">Situs Desktop Aktif</p>
                <p class="mt-1 text-[10px] text-muted">Tampilan desktop dipilih untuk sesi ini.</p>
            </div>
            <form method="POST" action="{{ route('display-mode') }}">
                @csrf
                <input type="hidden" name="mode" value="mobile">
                <button type="submit" class="rounded-lg border border-ink/15 px-3 py-2 text-xs font-bold">
                    Gunakan Ponsel
                </button>
            </form>
        </div>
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

            @if (auth()->user()->isOwner())
                <section class="mt-6">
                    <h2 class="text-sm font-bold uppercase tracking-wide text-muted">Kelola usaha</h2>
                    <div class="mt-3 divide-y divide-ink/10 overflow-hidden rounded-xl border border-ink/10 bg-card">
                        <a href="{{ route('owner.products.index') }}" class="flex items-center justify-between gap-4 px-4 py-4 transition hover:bg-cream/50">
                            <span class="font-semibold">Produk</span><span class="text-lg text-muted">›</span>
                        </a>
                        <a href="{{ route('owner.categories.index') }}" class="flex items-center justify-between gap-4 px-4 py-4 transition hover:bg-cream/50">
                            <span class="font-semibold">Kategori</span><span class="text-lg text-muted">›</span>
                        </a>
                        <a href="{{ route('owner.staff.index') }}" class="flex items-center justify-between gap-4 px-4 py-4 transition hover:bg-cream/50">
                            <span class="font-semibold">Manajemen staf</span><span class="text-lg text-muted">›</span>
                        </a>
                    </div>
                </section>
            @endif
        </div>
    </div>
    @endif
@endsection
