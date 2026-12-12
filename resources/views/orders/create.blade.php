@extends('layouts.app')

@section('title', 'Create order')

@section('content')
    <div class="max-w-3xl">
        <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-brand hover:underline">← All orders</a>
        <div class="mt-4">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">New sale</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Create an order</h1>
            <p class="mt-2 text-muted">Choose products and quantities. Prices and the total are calculated when you save.</p>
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

        @if ($products->isEmpty())
            <div class="mt-6 rounded-2xl border border-ink/10 bg-card p-5 text-muted">
                There are no active products available. Ask the owner to add or activate products.
            </div>
        @else
            <form method="POST" action="{{ route('orders.store') }}" class="mt-6 space-y-5" data-order-form>
                @csrf
                <section class="space-y-3" data-order-items>
                    <div @class([
                        'order-item grid gap-3 rounded-2xl border border-ink/10 bg-card',
                        'p-3' => ! auth()->user()->isOwner(),
                        'p-4' => auth()->user()->isOwner(),
                        'grid-cols-[4.25rem_minmax(0,1fr)_auto] items-center' => ! auth()->user()->isOwner(),
                        'sm:grid-cols-[1fr_9rem_auto] sm:items-end' => auth()->user()->isOwner(),
                    ])>
                        @unless (auth()->user()->isOwner())
                            <div class="grid aspect-square place-items-center rounded-xl bg-cream text-center" role="img" aria-label="Product photo placeholder">
                                <span>
                                    <span class="block text-2xl" aria-hidden="true">🍽️</span>
                                    <span class="mt-1 block text-[8px] font-medium leading-tight text-muted">Photo not available</span>
                                </span>
                            </div>
                        @endunless
                        <div>
                            <label for="item-product-0" class="mb-1.5 block text-sm font-semibold">Product</label>
                            <select id="item-product-0" name="items[0][product_id]" required class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                                <option value="">Choose a product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected(old('items.0.product_id') == $product->id)>
                                        {{ $product->name }} · Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            @unless (auth()->user()->isOwner())
                                <input id="item-quantity-0" name="items[0][quantity]" type="hidden" value="1" data-quantity-input>
                            @endunless
                        </div>
                        @if (auth()->user()->isOwner())
                            <div>
                                <label for="item-quantity-0" class="mb-1.5 block text-sm font-semibold">Quantity</label>
                                <input id="item-quantity-0" name="items[0][quantity]" type="number" min="1" step="1" value="{{ old('items.0.quantity', 1) }}" required data-quantity-input class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                            </div>
                        @endif
                        <button type="button" class="hidden min-h-12 rounded-xl border border-ink/15 px-3 font-semibold text-muted hover:bg-cream" data-remove-order-item aria-label="Remove item">
                            Remove
                        </button>
                    </div>
                </section>

                <template id="order-item-template">
                    <div @class([
                        'order-item grid gap-3 rounded-2xl border border-ink/10 bg-card',
                        'p-3' => ! auth()->user()->isOwner(),
                        'p-4' => auth()->user()->isOwner(),
                        'grid-cols-[4.25rem_minmax(0,1fr)_auto] items-center' => ! auth()->user()->isOwner(),
                        'sm:grid-cols-[1fr_9rem_auto] sm:items-end' => auth()->user()->isOwner(),
                    ])>
                        @unless (auth()->user()->isOwner())
                            <div class="grid aspect-square place-items-center rounded-xl bg-cream text-center" role="img" aria-label="Product photo placeholder">
                                <span>
                                    <span class="block text-2xl" aria-hidden="true">🍽️</span>
                                    <span class="mt-1 block text-[8px] font-medium leading-tight text-muted">Photo not available</span>
                                </span>
                            </div>
                        @endunless
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold" data-product-label>Product</label>
                            <select data-product-select required class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                                <option value="">Choose a product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} · Rp {{ number_format($product->price, 0, ',', '.') }}</option>
                                @endforeach
                            </select>
                            @unless (auth()->user()->isOwner())
                                <input data-quantity-input type="hidden" value="1">
                            @endunless
                        </div>
                        @if (auth()->user()->isOwner())
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold" data-quantity-label>Quantity</label>
                                <input data-quantity-input type="number" min="1" step="1" value="1" required class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                            </div>
                        @endif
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
                        Save order
                    </button>
                </div>
            </form>
        @endif
    </div>
@endsection
