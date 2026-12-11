<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\UserRole;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountRequestController extends Controller
{
    public function index(): View
    {
        return view('owner.account-requests.index', [
            'accountRequests' => User::query()
                ->where('status', 'pending')
                ->orderBy('created_at')
                ->paginate(10),
        ]);
    }

    public function update(Request $request, User $accountRequest): RedirectResponse
    {
        $this->ensurePending($accountRequest);

        $validated = $request->validate([
            'role' => ['required', Rule::in([
                UserRole::Owner->value,
                UserRole::Cashier->value,
            ])],
        ]);

        $accountRequest->update([
            'role' => UserRole::from($validated['role']),
            'status' => 'active',
        ]);

        return redirect()->route('owner.account-requests.index')
            ->with('status', 'Account request approved.');
    }

    public function destroy(User $accountRequest): RedirectResponse
    {
        $this->ensurePending($accountRequest);
        $accountRequest->delete();

        return redirect()->route('owner.account-requests.index')
            ->with('status', 'Account request rejected.');
    }

    private function ensurePending(User $accountRequest): void
    {
        abort_unless($accountRequest->status === 'pending', 404);
    }
}
