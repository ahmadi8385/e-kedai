@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Menu setup</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Categories</h1>
            <p class="mt-2 text-muted">Group products into clear, easy-to-browse sections.</p>
        </div>
        <a href="{{ route('owner.categories.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-2xl bg-brand px-5 py-3 font-semibold text-white shadow-sm hover:bg-brand/90">
            Add category
        </a>
    </div>

    @error('category')
        <p role="alert" class="mt-6 rounded-2xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $message }}</p>
    @enderror

    @if ($categories->isEmpty())
        <section class="mt-8 rounded-3xl border border-ink/10 bg-card p-8 text-center">
            <h2 class="text-xl font-bold">No categories yet</h2>
            <p class="mt-2 text-muted">Create a category before adding products.</p>
        </section>
    @else
        <section class="mt-8 divide-y divide-ink/10 overflow-hidden rounded-3xl border border-ink/10 bg-card shadow-sm">
            @foreach ($categories as $category)
                <article class="flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <h2 class="font-bold">{{ $category->name }}</h2>
                    <div class="flex gap-2">
                        <a href="{{ route('owner.categories.edit', $category) }}" class="inline-flex min-h-10 items-center rounded-xl border border-ink/15 px-3 text-sm font-semibold hover:bg-cream">Edit</a>
                        <form method="POST" action="{{ route('owner.categories.destroy', $category) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="min-h-10 rounded-xl border border-red-200 px-3 text-sm font-semibold text-red-700 hover:bg-red-50">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
            <div class="px-4 py-3 sm:px-6">{{ $categories->links() }}</div>
        </section>
    @endif
@endsection
