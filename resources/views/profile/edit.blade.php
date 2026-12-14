@extends('layouts.app')
@section('title', 'Mon profil')
@section('breadcrumb', 'Mon profil')
@section('content')
<div class="mx-auto max-w-5xl animate-rise-in space-y-6">
    <div><div class="page-kicker">Mon espace</div><h1 class="page-title">Mon profil</h1><p class="page-description">Gérez vos informations personnelles et vos accès.</p></div>
    <div class="grid gap-5 lg:grid-cols-[280px_minmax(0,1fr)]">
        <aside class="card h-fit overflow-hidden">
            <div class="h-20 bg-gradient-to-r from-[#15243a] via-[#134e4a] to-teal-600"></div>
            <div class="-mt-8 px-5 pb-5"><span class="flex h-16 w-16 items-center justify-center rounded-2xl border-4 border-white bg-gradient-to-br from-teal-400 to-cyan-600 text-xl font-bold text-white shadow-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</span><h2 class="mt-3 text-base font-bold text-slate-900">{{ $user->name }}</h2><p class="mt-1 text-xs text-slate-500">{{ $user->email }}</p><span class="mt-3 inline-flex rounded-full bg-teal-50 px-2.5 py-1 text-[10px] font-semibold capitalize text-teal-800">{{ ['admin' => 'Administrateur', 'agent' => 'Agent support', 'client' => 'Client'][auth()->user()->role] }}</span><div class="mt-5 border-t border-slate-100 pt-4"><p class="text-[10px] font-medium text-slate-400">Membre depuis</p><p class="mt-1 text-xs font-semibold text-slate-700">{{ $user->created_at->translatedFormat('d F Y') }}</p></div></div>
        </aside>
        <form method="POST" action="{{ route('profile.update') }}" class="card space-y-6 p-5 md:p-7">
            @csrf @method('PATCH')
            <div><h2 class="text-sm font-bold text-slate-900">Informations personnelles</h2><p class="mt-1 text-xs text-slate-500">Ces informations sont associées à votre compte SupportDesk Pro.</p></div>
            <div class="grid gap-5 sm:grid-cols-2"><div><label class="form-label" for="name">Nom complet</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="120" autocomplete="name" class="form-input"></div><div><label class="form-label" for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="form-input"></div></div>
            <div class="border-t border-slate-100 pt-5"><h2 class="text-sm font-bold text-slate-900">Sécurité du compte</h2><p class="mt-1 text-xs text-slate-500">Laissez ces champs vides si vous ne souhaitez pas changer de mot de passe.</p></div>
            <div class="grid gap-5 sm:grid-cols-2"><div><label class="form-label" for="password">Nouveau mot de passe</label><input id="password" name="password" type="password" minlength="10" autocomplete="new-password" class="form-input" placeholder="10 caractères minimum"></div><div><label class="form-label" for="password_confirmation">Confirmer le mot de passe</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="form-input"></div><div class="sm:col-span-2"><label class="form-label" for="current_password">Mot de passe actuel <span class="font-normal text-slate-400">(requis pour le modifier)</span></label><input id="current_password" name="current_password" type="password" autocomplete="current-password" class="form-input"></div></div>
            <div class="flex justify-end border-t border-slate-100 pt-5"><button class="btn-primary"><x-icon name="check" class="h-4 w-4"/>Enregistrer le profil</button></div>
        </form>
    </div>
</div>
@endsection
