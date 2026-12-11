@extends('layouts.app')

@section('title', 'Edit product')

@section('content')
    <div class="max-w-2xl">
        <a href="{{ route('owner.products.index') }}" class="text-sm font-semibold text-brand hover:underline">← Products</a>
        <div class="mt-4">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Menu setup</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Edit product</h1>
        </div>
        <form method="POST" action="{{ route('owner.products.update', $product) }}" class="mt-6 space-y-5 rounded-3xl border border-ink/10 bg-card p-5 shadow-sm sm:p-7">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold">Product name</label>
                <input id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="255" autofocus class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                @error('name') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="category_id" class="mb-1.5 block text-sm font-semibold">Category</label>
                <select id="category_id" name="category_id" required class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="price" class="mb-1.5 block text-sm font-semibold">Price (Rp)</label>
                <input id="price" name="price" type="number" min="0" step="1" value="{{ old('price', $product->price) }}" required class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                @error('price') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <input type="hidden" name="is_active" value="0">
            <label class="flex items-center gap-3 rounded-xl bg-cream px-4 py-3 text-sm font-semibold">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="size-4 accent-brand">
                Active for new orders
            </label>
            <button type="submit" class="min-h-12 w-full rounded-xl bg-brand px-5 font-semibold text-white hover:bg-brand/90">Save changes</button>
        </form>
    </div>
@endsection
