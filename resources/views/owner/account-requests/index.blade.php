@extends('layouts.app')

@section('title', 'Account requests')

@section('content')
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-brand">Shop access</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Account requests</h1>
        <p class="mt-2 text-muted">Choose a role before approving an account. Approved users can sign in immediately.</p>
    </div>

    @if ($errors->any())
        <div role="alert" class="mt-6 rounded-2xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($accountRequests->isEmpty())
        <section class="mt-8 rounded-3xl border border-ink/10 bg-card p-8 text-center">
            <h2 class="text-xl font-bold">No pending requests</h2>
            <p class="mt-2 text-muted">New account requests will appear here for your review.</p>
        </section>
    @else
        <section class="mt-8 space-y-4">
            @foreach ($accountRequests as $accountRequest)
                <article class="rounded-3xl border border-ink/10 bg-card p-5 shadow-sm sm:p-6">
                    <div class="min-w-0">
                        <h2 class="truncate font-bold">{{ $accountRequest->name }}</h2>
                        <p class="mt-1 truncate text-sm font-medium">{{ $accountRequest->username }}</p>
                        <p class="mt-1 truncate text-sm text-muted">{{ $accountRequest->email }}</p>
                    </div>

                    <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                        <form method="POST" action="{{ route('owner.account-requests.update', $accountRequest) }}" class="flex flex-1 flex-col gap-3 sm:flex-row">
                            @csrf
                            @method('PUT')
                            <label for="role-{{ $accountRequest->id }}" class="sr-only">Role for {{ $accountRequest->name }}</label>
                            <select id="role-{{ $accountRequest->id }}" name="role" required class="min-h-11 flex-1 rounded-xl border border-ink/15 bg-white px-3">
                                <option value="cashier">Cashier</option>
                                <option value="owner">Owner</option>
                            </select>
                            <button type="submit" class="min-h-11 rounded-xl bg-brand px-4 font-semibold text-white hover:bg-brand/90">
                                Approve
                            </button>
                        </form>

                        <form method="POST" action="{{ route('owner.account-requests.destroy', $accountRequest) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="min-h-11 w-full rounded-xl border border-red-200 px-4 font-semibold text-red-700 hover:bg-red-50 sm:w-auto">
                                Reject
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach

            <div class="px-2 py-3">
                {{ $accountRequests->links() }}
            </div>
        </section>
    @endif
@endsection
