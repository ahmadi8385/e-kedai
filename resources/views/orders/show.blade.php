@extends('layouts.app')

@section('title', 'Order #'.$order->id)

@section('content')
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-brand hover:underline">← All orders</a>
            <p class="mt-5 text-sm font-semibold uppercase tracking-[0.18em] text-brand">Order details</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Order #{{ $order->id }}</h1>
            <p class="mt-2 text-muted">Created by {{ $order->user->name }} · {{ $order->created_at->format('M j, Y · g:i A') }}</p>
        </div>
        @can('manage-shop')
            <div class="flex gap-2">
                <a href="{{ route('orders.edit', $order) }}" class="inline-flex min-h-11 items-center rounded-xl border border-ink/15 px-4 font-semibold hover:bg-card">Edit order</a>
                <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Delete this order? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="min-h-11 rounded-xl border border-red-200 px-4 font-semibold text-red-700 hover:bg-red-50">Delete</button>
                </form>
            </div>
        @endcan
    </div>

    <section class="mt-6 flex flex-col gap-3 rounded-2xl border border-ink/10 bg-card p-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold">Order status</p>
            <span @class([
                'mt-2 inline-flex rounded-full px-3 py-1 text-sm font-semibold',
                'bg-green-100 text-green-700' => $order->completed,
                'bg-orange-100 text-orange-700' => ! $order->completed,
            ])>
                {{ $order->completed ? 'Done' : 'Not done' }}
            </span>
        </div>
        <form method="POST" action="{{ route('orders.completion.update', $order) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="completed" value="{{ $order->completed ? '0' : '1' }}">
            <button type="submit" class="min-h-11 rounded-xl bg-brand px-4 font-semibold text-white transition hover:bg-brand/90">
                {{ $order->completed ? 'Mark not done' : 'Mark done' }}
            </button>
        </form>
    </section>

    <section class="mt-8 overflow-hidden rounded-3xl border border-ink/10 bg-card shadow-sm">
        <div class="hidden grid-cols-[1fr_auto_auto_auto] gap-4 border-b border-ink/10 bg-cream/70 px-6 py-3 text-xs font-bold uppercase tracking-[0.14em] text-muted sm:grid">
            <span>Item</span>
            <span>Price</span>
            <span>Qty</span>
            <span class="text-right">Subtotal</span>
        </div>
        <div class="divide-y divide-ink/10">
            @foreach ($order->items as $item)
                <div class="grid gap-2 px-4 py-4 sm:grid-cols-[1fr_auto_auto_auto] sm:items-center sm:gap-6 sm:px-6">
                    <span class="font-semibold">{{ $item->product_name }}</span>
                    <span class="text-sm text-muted">Rp {{ number_format($item->unit_price, 0, ',', '.') }} each</span>
                    <span class="text-sm">× {{ $item->quantity }}</span>
                    <span class="font-semibold sm:text-right">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>
        <div class="flex items-center justify-between border-t border-ink/10 bg-cream/70 px-4 py-5 sm:px-6">
            <span class="font-bold">Total</span>
            <span class="text-xl font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
        </div>
    </section>
@endsection
