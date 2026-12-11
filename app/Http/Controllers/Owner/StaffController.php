<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\UserRole;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(): View
    {
        return view('owner.staff.index', [
            'staff' => User::query()
                ->where('role', UserRole::Cashier)
                ->where('status', 'active')
                ->orderBy('name')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('owner.staff.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => mb_strtolower(trim((string) $request->input('username'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash:ascii', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => UserRole::Cashier,
        ]);

        return redirect()->route('owner.staff.index')->with('status', 'Cashier account created.');
    }

    public function edit(User $staff): View
    {
        $this->ensureCashier($staff);

        return view('owner.staff.edit', [
            'staff' => $staff,
        ]);
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        $this->ensureCashier($staff);

        $request->merge([
            'username' => mb_strtolower(trim((string) $request->input('username'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'alpha_dash:ascii',
                Rule::unique('users', 'username')->ignore($staff),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($staff),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $staff->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            ...(! empty($validated['password']) ? ['password' => $validated['password']] : []),
        ]);

        return redirect()->route('owner.staff.index')->with('status', 'Cashier account updated.');
    }

    public function destroy(User $staff): RedirectResponse
    {
        $this->ensureCashier($staff);

        if ($staff->orders()->exists()) {
            return back()->withErrors([
                'staff' => 'This cashier has order history and cannot be deleted.',
            ]);
        }

        $staff->delete();

        return redirect()->route('owner.staff.index')->with('status', 'Cashier account deleted.');
    }

    private function ensureCashier(User $staff): void
    {
        abort_unless($staff->role === UserRole::Cashier, 404);
    }
}
