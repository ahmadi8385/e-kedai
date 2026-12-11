@extends('layouts.app')

@section('title', 'Staff')

@section('content')
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Shop access</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Cashier accounts</h1>
            <p class="mt-2 text-muted">Create staff logins and reset passwords. Owner accounts are managed separately.</p>
        </div>
        <a href="{{ route('owner.staff.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-2xl bg-brand px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-brand/90">
            Add cashier
        </a>
    </div>

    @error('staff')
        <p role="alert" class="mt-6 rounded-2xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $message }}</p>
    @enderror

    @if ($staff->isEmpty())
        <section class="mt-8 rounded-3xl border border-ink/10 bg-card p-8 text-center">
            <h2 class="text-xl font-bold">No cashier accounts yet</h2>
            <p class="mt-2 text-muted">Add a cashier to give a staff member private access.</p>
        </section>
    @else
        <section class="mt-8 divide-y divide-ink/10 overflow-hidden rounded-3xl border border-ink/10 bg-card shadow-sm">
            @foreach ($staff as $cashier)
                <article class="flex flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div class="min-w-0">
                        <h2 class="truncate font-bold">{{ $cashier->name }}</h2>
                        <p class="mt-1 truncate text-sm font-medium">{{ $cashier->username }}</p>
                        <p class="mt-1 truncate text-sm text-muted">{{ $cashier->email }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('owner.staff.edit', $cashier) }}" class="inline-flex min-h-10 items-center rounded-xl border border-ink/15 px-3 text-sm font-semibold hover:bg-cream">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('owner.staff.destroy', $cashier) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="min-h-10 rounded-xl border border-red-200 px-3 text-sm font-semibold text-red-700 hover:bg-red-50">
                                Delete
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
            <div class="px-4 py-3 sm:px-6">
                {{ $staff->links() }}
            </div>
        </section>
    @endif
@endsection
