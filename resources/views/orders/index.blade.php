@extends('layouts.app')

@section('title', 'Orders')

@section('content')
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Daily sales</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Orders</h1>
            <p class="mt-2 text-muted">Create an order or review the shop's recent sales.</p>
        </div>
        <a href="{{ route('orders.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-2xl bg-brand px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-brand/90">
            Create order
        </a>
    </div>

    @if ($orders->isEmpty())
        <section class="mt-8 rounded-3xl border border-ink/10 bg-card p-8 text-center sm:p-12">
            <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-cream text-2xl">☕</span>
            <h2 class="mt-4 text-xl font-bold">No orders yet</h2>
            <p class="mt-2 text-muted">Your first order will show up here.</p>
            <a href="{{ route('orders.create') }}" class="mt-5 inline-flex rounded-xl px-4 py-2 font-semibold text-brand hover:bg-cream">Start an order</a>
        </section>
    @else
        <section class="mt-8 overflow-hidden rounded-3xl border border-ink/10 bg-card shadow-sm">
            <div class="hidden grid-cols-[1fr_1.2fr_1fr_auto] gap-4 border-b border-ink/10 bg-cream/70 px-6 py-3 text-xs font-bold uppercase tracking-[0.14em] text-muted sm:grid">
                <span>Order</span>
                <span>Created by</span>
                <span>Total</span>
                <span></span>
            </div>
            <div class="divide-y divide-ink/10">
                @foreach ($orders as $order)
                    <a href="{{ route('orders.show', $order) }}" class="grid gap-2 px-4 py-4 transition hover:bg-cream/60 sm:grid-cols-[1fr_1.2fr_1fr_auto] sm:items-center sm:gap-4 sm:px-6">
                        <span class="flex flex-col gap-1">
                            <span class="font-bold">Order #{{ $order->id }}</span>
                            <span @class([
                                'inline-flex w-fit rounded-full px-2 py-0.5 text-xs font-semibold',
                                'bg-green-100 text-green-700' => $order->completed,
                                'bg-orange-100 text-orange-700' => ! $order->completed,
                            ])>
                                {{ $order->completed ? 'Done' : 'Not done' }}
                            </span>
                        </span>
                        <span class="text-sm text-muted">{{ $order->user->name }}</span>
                        <span class="font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        <span class="text-sm font-semibold text-brand">View <span aria-hidden="true">→</span></span>
                    </a>
                @endforeach
            </div>
            <div class="border-t border-ink/10 px-4 py-3 sm:px-6">
                {{ $orders->links() }}
            </div>
        </section>
    @endif
@endsection
