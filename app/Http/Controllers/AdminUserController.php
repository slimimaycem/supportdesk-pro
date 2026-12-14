<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->string('role')))
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($inner) => $inner
                ->where('name', 'like', '%'.$request->string('q').'%')
                ->orWhere('email', 'like', '%'.$request->string('q').'%')))
            ->withCount(['requestedTickets', 'assignedTickets', 'comments', 'statusLogs', 'articles'])
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('users.index', ['users' => $users]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'agent', 'client'])],
            'password' => ['required', 'string', 'confirmed', 'min:10', 'max:128'],
            'is_active' => ['required', 'boolean'],
        ]);

        User::create($data);

        return redirect()->route('users.index', ['role' => $data['role']])
            ->with('success', 'Le compte a été créé.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['admin', 'agent', 'client'])],
            'is_active' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($data, $request, $user): void {
            $user = User::query()->lockForUpdate()->findOrFail($user->id);

            abort_if(
                $user->is($request->user()) && ($data['role'] !== $user->role || ! $data['is_active']),
                422,
                'Vous ne pouvez pas modifier ou désactiver votre propre accès administrateur.'
            );

            if ($user->hasRole('admin') && $user->is_active && ($data['role'] !== 'admin' || ! $data['is_active'])) {
                $this->preventRemovingLastActiveAdministrator($user);
            }

            $user->update($data);
        });

        return back()->with('success', 'Le compte a été mis à jour.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        DB::transaction(function () use ($request, $user): void {
            $user = User::query()->lockForUpdate()->findOrFail($user->id);

            if ($user->is($request->user())) {
                throw ValidationException::withMessages([
                    'user' => 'Vous ne pouvez pas supprimer votre propre compte administrateur.',
                ]);
            }

            if ($user->hasRole('admin') && $user->is_active) {
                $this->preventRemovingLastActiveAdministrator($user);
            }

            if (
                $user->requestedTickets()->exists()
                || $user->assignedTickets()->exists()
                || $user->comments()->exists()
                || $user->statusLogs()->exists()
                || $user->articles()->exists()
            ) {
                throw ValidationException::withMessages([
                    'user' => 'Ce compte est associé à des tickets, commentaires ou articles. Désactivez-le pour conserver son historique.',
                ]);
            }

            $user->delete();
        });

        return redirect()->route('users.index')->with('success', 'Le compte a été supprimé.');
    }

    private function preventRemovingLastActiveAdministrator(User $user): void
    {
        $activeAdministratorIds = User::query()
            ->where('role', 'admin')
            ->where('is_active', true)
            ->lockForUpdate()
            ->pluck('id');

        if ($activeAdministratorIds->count() === 1 && $activeAdministratorIds->contains($user->id)) {
            throw ValidationException::withMessages([
                'user' => 'SupportDesk Pro doit conserver au moins un administrateur actif.',
            ]);
        }
    }
}
