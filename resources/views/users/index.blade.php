@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('breadcrumb', 'Utilisateurs')
@section('content')
<div class="animate-rise-in space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div><p class="page-kicker">Administration</p><h1 class="page-title">{{ request('role') === 'agent' ? 'Équipe support' : 'Équipe & utilisateurs' }}</h1><p class="page-description">{{ request('role') === 'agent' ? 'Suivez les comptes et la charge des agents de support.' : 'Gérez les rôles et les accès à votre espace support.' }}</p></div>
        <span class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200/80 bg-white/80 px-3 py-2 text-xs font-semibold text-slate-600"><x-icon name="users" class="h-4 w-4 text-teal-700"/>{{ $users->total() }} compte{{ $users->total() === 1 ? '' : 's' }}</span>
    </div>
    <details class="card overflow-hidden" @if($errors->hasAny(['name', 'email', 'role', 'password', 'is_active'])) open @endif>
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-4 transition hover:bg-slate-50/70 sm:px-5">
            <span class="flex min-w-0 items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700"><x-icon name="user-cog" class="h-5 w-5"/></span>
                <span class="min-w-0"><span class="block text-sm font-bold text-slate-900">Créer un compte</span><span class="mt-1 block text-xs text-slate-500">Ajouter un administrateur, un agent ou un client.</span></span>
            </span>
            <span class="btn-primary shrink-0 px-3 py-2 text-xs"><x-icon name="plus" class="h-4 w-4"/>Nouveau compte</span>
        </summary>
        <form method="POST" action="{{ route('users.store') }}" class="border-t border-slate-100 p-4 sm:p-5">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <div>
                    <label class="form-label" for="new-user-name">Nom complet</label>
                    <input id="new-user-name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" class="form-input" placeholder="Camille Martin">
                    @error('name')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="new-user-email">Adresse e-mail</label>
                    <input id="new-user-email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="form-input" placeholder="camille@entreprise.fr">
                    @error('email')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="new-user-role">Rôle</label>
                    <select id="new-user-role" name="role" required class="form-select">
                        @foreach(['client' => 'Client', 'agent' => 'Agent', 'admin' => 'Administrateur'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('role', request('role') === 'agent' ? 'agent' : 'client') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="new-user-password">Mot de passe provisoire</label>
                    <input id="new-user-password" name="password" type="password" required minlength="10" maxlength="128" autocomplete="new-password" class="form-input" placeholder="10 caractères minimum">
                    @error('password')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="new-user-password-confirmation">Confirmer le mot de passe</label>
                    <input id="new-user-password-confirmation" name="password_confirmation" type="password" required minlength="10" maxlength="128" autocomplete="new-password" class="form-input">
                </div>
                <div>
                    <label class="form-label" for="new-user-active">Accès au compte</label>
                    <select id="new-user-active" name="is_active" required class="form-select">
                        <option value="1" @selected(old('is_active', '1') === '1')>Actif</option>
                        <option value="0" @selected(old('is_active') === '0')>Désactivé</option>
                    </select>
                    @error('is_active')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="mt-5 flex flex-col justify-between gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center">
                <p class="max-w-2xl text-[11px] leading-5 text-slate-500">Aucune invitation automatique n’est envoyée : transmettez le mot de passe provisoire à la personne par un canal sécurisé.</p>
                <button type="submit" class="btn-primary justify-center"><x-icon name="plus" class="h-4 w-4"/>Créer le compte</button>
            </div>
        </form>
    </details>
    <form method="GET" class="card flex flex-col gap-3 p-4 sm:flex-row"><input class="form-input min-w-0 flex-1" name="q" value="{{ request('q') }}" placeholder="Rechercher un nom ou un e-mail…"><select class="form-select sm:w-48" name="role"><option value="">Tous les rôles</option>@foreach(['admin' => 'Administrateur', 'agent' => 'Agent', 'client' => 'Client'] as $value => $label)<option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>@endforeach</select><button class="btn-primary justify-center"><x-icon name="search" class="h-4 w-4"/>Rechercher</button></form>
    <section class="card overflow-hidden">
        <div class="divide-y divide-slate-100 xl:hidden">
            @forelse($users as $user)
                <article class="p-4 sm:p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        <div class="min-w-0 flex-1"><p class="truncate text-sm font-semibold text-slate-800">{{ $user->name }} @if($user->is(auth()->user()))<span class="text-[10px] font-medium text-slate-400">(vous)</span>@endif</p><p class="mt-0.5 truncate text-[11px] text-slate-500">{{ $user->email }}</p></div>
                        <span class="status-badge {{ $user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $user->is_active ? 'Actif' : 'Inactif' }}</span>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-2"><div class="rounded-xl bg-slate-50 p-3"><p class="text-[9px] font-semibold uppercase tracking-wide text-slate-400">Tickets clients</p><p class="mt-1 text-sm font-bold text-slate-800">{{ $user->requested_tickets_count }}</p></div><div class="rounded-xl bg-slate-50 p-3"><p class="text-[9px] font-semibold uppercase tracking-wide text-slate-400">Tickets assignés</p><p class="mt-1 text-sm font-bold text-slate-800">{{ $user->assigned_tickets_count }}</p></div></div>
                    <form id="user-mobile-{{ $user->id }}" method="POST" action="{{ route('users.update', $user) }}" class="mt-4 flex items-end gap-2">@csrf @method('PATCH')<div class="min-w-0 flex-1"><label class="form-label" for="mobile-role-{{ $user->id }}">Rôle et accès</label><select id="mobile-role-{{ $user->id }}" name="role" class="form-select py-2 text-xs">@foreach(['admin' => 'Administrateur', 'agent' => 'Agent', 'client' => 'Client'] as $value => $label)<option value="{{ $value }}" @selected($user->role === $value)>{{ $label }}</option>@endforeach</select></div><input type="hidden" name="is_active" value="{{ $user->is_active ? 1 : 0 }}"><button class="btn-primary shrink-0 px-3 py-2 text-xs">Enregistrer</button></form>
                    @unless($user->is(auth()->user()))
                        <form method="POST" action="{{ route('users.update', $user) }}" class="mt-2">@csrf @method('PATCH')<input type="hidden" name="role" value="{{ $user->role }}"><input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}"><button class="btn-secondary w-full justify-center px-3 py-2 text-xs">{{ $user->is_active ? 'Désactiver ce compte' : 'Réactiver ce compte' }}</button></form>
                        @if($user->requested_tickets_count + $user->assigned_tickets_count + $user->comments_count + $user->status_logs_count + $user->articles_count === 0)
                            <form method="POST" action="{{ route('users.destroy', $user) }}" class="mt-2" onsubmit="return confirm('Supprimer définitivement ce compte ?')">@csrf @method('DELETE')<button class="btn-danger w-full justify-center">Supprimer le compte</button></form>
                        @else
                            <p class="mt-3 text-center text-[10px] text-slate-400">Un historique est associé : désactivez le compte pour conserver les données.</p>
                        @endif
                    @endunless
                </article>
            @empty
                <p class="p-8 text-center text-sm text-slate-500">Aucun utilisateur trouvé.</p>
            @endforelse
        </div>
        <div class="hidden overflow-x-auto xl:block"><table class="w-full min-w-[850px]">
            <thead><tr class="table-head"><th class="px-6 py-3.5">Utilisateur</th><th class="px-4 py-3.5">Tickets clients</th><th class="px-4 py-3.5">Tickets assignés</th><th class="px-4 py-3.5">Rôle & accès</th><th class="px-6 py-3.5">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                    <tr><td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-700">{{ strtoupper(substr($user->name, 0, 1)) }}</span><div><p class="text-xs font-semibold text-slate-800">{{ $user->name }} @if($user->is(auth()->user()))<span class="text-[10px] text-slate-400">(vous)</span>@endif</p><p class="mt-1 text-[10px] text-slate-400">{{ $user->email }}</p></div></div></td><td class="px-4 py-4 text-xs text-slate-600">{{ $user->requested_tickets_count }}</td><td class="px-4 py-4 text-xs text-slate-600">{{ $user->assigned_tickets_count }}</td>
                        <td class="px-4 py-4"><form id="user-{{ $user->id }}" method="POST" action="{{ route('users.update', $user) }}">@csrf @method('PATCH')<select name="role" class="form-select py-2 text-xs">@foreach(['admin' => 'Administrateur', 'agent' => 'Agent', 'client' => 'Client'] as $value => $label)<option value="{{ $value }}" @selected($user->role === $value)>{{ $label }}</option>@endforeach</select><input type="hidden" name="is_active" value="{{ $user->is_active ? 1 : 0 }}"></form></td>
                        <td class="px-6 py-4"><div class="flex flex-wrap gap-2"><button form="user-{{ $user->id }}" class="btn-secondary px-3 py-2 text-[11px]">Enregistrer</button>@unless($user->is(auth()->user()))<form method="POST" action="{{ route('users.update', $user) }}">@csrf @method('PATCH')<input type="hidden" name="role" value="{{ $user->role }}"><input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}"><button class="btn-secondary px-3 py-2 text-[11px]">{{ $user->is_active ? 'Désactiver' : 'Activer' }}</button></form>@if($user->requested_tickets_count + $user->assigned_tickets_count + $user->comments_count + $user->status_logs_count + $user->articles_count === 0)<form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Supprimer définitivement ce compte ?')">@csrf @method('DELETE')<button class="btn-danger px-3 py-2 text-[11px]">Supprimer</button></form>@else<span class="self-center text-[10px] text-slate-400">Historique conservé</span>@endif @endunless</div></td>
                    </tr>
                @empty<tr><td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">Aucun utilisateur trouvé.</td></tr>@endforelse
            </tbody>
        </table></div>
        @if($users->hasPages())<div class="border-t border-slate-100 px-5 py-4">{{ $users->links() }}</div>@endif
    </section>
</div>
@endsection
