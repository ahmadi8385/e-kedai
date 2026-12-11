@extends('layouts.app')

@section('title', 'Edit order #'.$order->id)

@section('content')
    <div class="max-w-3xl">
        <a href="{{ route('orders.show', $order) }}" class="text-sm font-semibold text-brand hover:underline">← Order #{{ $order->id }}</a>
        <div class="mt-4">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Owner action</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Edit order #{{ $order->id }}</h1>
            <p class="mt-2 text-muted">Existing items keep the price recorded when the order was first saved.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mt-6 rounded-2xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold">Please check the order details.</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('orders.update', $order) }}" class="mt-6 space-y-5" data-order-form>
            @csrf
            @method('PUT')
            <section class="space-y-3" data-order-items>
                @foreach ($order->items as $index => $item)
                    <div class="order-item grid gap-3 rounded-2xl border border-ink/10 bg-card p-4 sm:grid-cols-[1fr_9rem_auto] sm:items-end">
                        <div>
                            <label for="item-product-{{ $index }}" class="mb-1.5 block text-sm font-semibold">Product</label>
                            <select id="item-product-{{ $index }}" name="items[{{ $index }}][product_id]" required class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected(old("items.{$index}.product_id", $item->product_id) == $product->id)>
                                        {{ $product->name }}{{ $item->product_id === $product->id ? ' · saved at Rp '.number_format($item->unit_price, 0, ',', '.') : ' · Rp '.number_format($product->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="item-quantity-{{ $index }}" class="mb-1.5 block text-sm font-semibold">Quantity</label>
                            <input id="item-quantity-{{ $index }}" name="items[{{ $index }}][quantity]" type="number" min="1" step="1" value="{{ old("items.{$index}.quantity", $item->quantity) }}" required class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                        </div>
                        <button type="button" class="min-h-12 rounded-xl border border-ink/15 px-3 font-semibold text-muted hover:bg-cream" data-remove-order-item aria-label="Remove item">
                            Remove
                        </button>
                    </div>
                @endforeach
            </section>

            <template id="order-item-template">
                <div class="order-item grid gap-3 rounded-2xl border border-ink/10 bg-card p-4 sm:grid-cols-[1fr_9rem_auto] sm:items-end">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold" data-product-label>Product</label>
                        <select data-product-select required class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                            <option value="">Choose a product</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} · Rp {{ number_format($product->price, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold" data-quantity-label>Quantity</label>
                        <input data-quantity-input type="number" min="1" step="1" value="1" required class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                    </div>
                    <button type="button" class="min-h-12 rounded-xl border border-ink/15 px-3 font-semibold text-muted hover:bg-cream" data-remove-order-item>
                        Remove
                    </button>
                </div>
            </template>

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-between">
                <button type="button" data-add-order-item class="min-h-12 rounded-xl border border-brand/30 px-4 font-semibold text-brand hover:bg-brand/5">
                    + Add another item
                </button>
                <button type="submit" class="min-h-12 rounded-xl bg-brand px-5 font-semibold text-white shadow-sm hover:bg-brand/90">
                    Save changes
                </button>
            </div>
        </form>
    </div>
@endsection
