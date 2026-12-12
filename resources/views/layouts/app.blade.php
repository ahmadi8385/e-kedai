<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Ruang kerja kedai') · Kedai Kita</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body @class([
        'min-h-screen text-ink antialiased',
        'bg-[#f7f7f7]' => session('display_mode', 'mobile') !== 'desktop',
        'bg-cream' => session('display_mode', 'mobile') === 'desktop',
    ])>
        @if (session('display_mode', 'mobile') === 'desktop')
        <header class="border-b border-ink/10 bg-card">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between gap-4">
                    <a href="{{ auth()->user()->isOwner() ? route('owner.dashboard') : route('orders.index') }}" class="flex items-center gap-3">
                        <span class="grid size-11 place-items-center rounded-2xl bg-brand text-lg font-bold text-white">K</span>
                        <span>
                            <span class="block text-lg font-bold leading-tight">Kedai Kita</span>
                            <span class="text-xs font-medium uppercase tracking-[0.18em] text-muted">Ruang kerja kedai</span>
                        </span>
                    </a>
                    <div class="flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-muted">{{ auth()->user()->isOwner() ? 'Pemilik' : 'Kasir' }}</p>
                        </div>
                        @if (session('display_mode', 'mobile') === 'desktop')
                            <form method="POST" action="{{ route('display-mode') }}">
                                @csrf
                                <input type="hidden" name="mode" value="mobile">
                                <button type="submit" class="rounded-xl border border-ink/15 px-3 py-2 text-xs font-semibold transition hover:bg-cream">
                                    Situs Desktop Aktif
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-xl border border-ink/15 px-3 py-2 text-sm font-semibold transition hover:bg-cream">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>

                <nav aria-label="Navigasi utama" class="hidden gap-2 overflow-x-auto pb-1 lg:flex">
                    @can('manage-shop')
                        <a href="{{ route('owner.dashboard') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Beranda</a>
                    @endcan
                    @cannot('manage-shop')
                        <a href="{{ route('cashier.dashboard') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Beranda</a>
                        <a href="{{ route('cashier.menu') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Menu</a>
                    @endcannot
                    <a href="{{ route('orders.index') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Pesanan</a>
                    @can('manage-shop')
                        <a href="{{ route('owner.products.index') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Produk</a>
                        <a href="{{ route('owner.categories.index') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Kategori</a>
                        <a href="{{ route('owner.staff.index') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Staf</a>
                        <a href="{{ route('owner.account-requests.index') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Permintaan akun</a>
                        <a href="{{ route('owner.password.edit') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Ubah kata sandi</a>
                    @endcan
                    <a href="{{ route('profile') }}" class="shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition hover:bg-cream">Profil</a>
                </nav>
            </div>
        </header>
        @endif

        <main @class([
            'mx-auto px-4 py-5 pb-24',
            'max-w-md' => session('display_mode', 'mobile') !== 'desktop',
            'max-w-7xl px-4 py-6 pb-28 sm:px-6 sm:py-8 sm:pb-28 lg:px-8 lg:pb-8' => session('display_mode', 'mobile') === 'desktop',
        ])>
            @if (session('display_mode', 'mobile') !== 'desktop')
                <div class="mb-3 flex justify-end">
                    <form method="POST" action="{{ route('display-mode') }}">
                        @csrf
                        <input type="hidden" name="mode" value="desktop">
                        <button type="submit" class="rounded-full border border-ink/10 bg-card px-3 py-1.5 text-[10px] font-bold text-muted">
                            Tampilan Situs: Ponsel
                        </button>
                    </form>
                </div>
            @endif
            @if (session('status'))
                <div role="status" class="mb-6 rounded-2xl border border-brand/20 bg-card px-4 py-3 text-sm font-medium text-brand">
                    {{ session('status') }}
                </div>
            @endif
            @yield('content')
        </main>

        @if (session('display_mode', 'mobile') !== 'desktop')
        <nav aria-label="Navigasi bawah" class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-4 border-t border-ink/10 bg-card/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-8px_24px_rgba(48,36,29,0.06)] backdrop-blur">
            <a href="{{ auth()->user()->isOwner() ? route('owner.dashboard') : route('cashier.dashboard') }}" @class(['flex flex-col items-center gap-1 px-2 py-2 text-xs font-semibold transition', 'text-brand' => request()->routeIs('owner.dashboard', 'cashier.dashboard'), 'text-muted hover:text-brand' => ! request()->routeIs('owner.dashboard', 'cashier.dashboard')])>
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z"/></svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('orders.index') }}" @class(['flex flex-col items-center gap-1 px-2 py-2 text-xs font-semibold transition', 'text-brand' => request()->routeIs('orders.index', 'orders.show'), 'text-muted hover:text-brand' => ! request()->routeIs('orders.index', 'orders.show')])>
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10v3h3v15H4V6h3V3Zm0 3h10M8 11h8m-8 4h8"/></svg>
                <span>Pesanan</span>
            </a>
            <a href="{{ auth()->user()->isOwner() ? route('owner.products.index') : route('cashier.menu') }}" @class(['flex flex-col items-center gap-1 px-2 py-2 text-xs font-semibold transition', 'text-brand' => request()->routeIs('owner.products.*', 'owner.categories.*', 'cashier.menu', 'orders.create'), 'text-muted hover:text-brand' => ! request()->routeIs('owner.products.*', 'owner.categories.*', 'cashier.menu', 'orders.create')])>
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14l-1 12H6L5 8Zm3 0a4 4 0 0 1 8 0M9 12v.01M15 12v.01"/></svg>
                <span>Menu</span>
            </a>
            <a href="{{ route('profile') }}" @class(['flex flex-col items-center gap-1 px-2 py-2 text-xs font-semibold transition', 'text-brand' => request()->routeIs('profile'), 'text-muted hover:text-brand' => ! request()->routeIs('profile')])>
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/></svg>
                <span>Profil</span>
            </a>
        </nav>
        @endif
    </body>
</html>
