@extends('layouts.app')

@section('title', 'Edit category')

@section('content')
    <div class="max-w-2xl">
        <a href="{{ route('owner.categories.index') }}" class="text-sm font-semibold text-brand hover:underline">← Categories</a>
        <div class="mt-4">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Menu setup</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Edit category</h1>
        </div>
        <form method="POST" action="{{ route('owner.categories.update', $category) }}" class="mt-6 space-y-5 rounded-3xl border border-ink/10 bg-card p-5 shadow-sm sm:p-7">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold">Category name</label>
                <input id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="255" autofocus class="w-full rounded-xl border border-ink/15 bg-white px-3 py-3">
                @error('name')
                    <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="min-h-12 w-full rounded-xl bg-brand px-5 font-semibold text-white hover:bg-brand/90">Save changes</button>
        </form>
    </div>
@endsection
