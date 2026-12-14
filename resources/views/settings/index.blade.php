@extends('layouts.app')
@section('title', 'Paramètres')
@section('breadcrumb', 'Paramètres')
@section('content')
<div class="mx-auto max-w-5xl animate-rise-in space-y-6">
    <div><div class="page-kicker">Mon espace</div><h1 class="page-title">Paramètres</h1><p class="page-description">Configuration et informations de votre espace SupportDesk Pro.</p></div>
    <section class="card overflow-hidden">
        <div class="flex items-start gap-4 border-b border-slate-100 p-5 md:p-6"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700"><x-icon name="settings"/></span><div><h2 class="text-sm font-bold text-slate-900">Préférences de l’application</h2><p class="mt-1 text-xs text-slate-500">Réglages actuellement appliqués à cet environnement.</p></div></div>
        <dl class="divide-y divide-slate-100 px-5 md:px-6">
            <div class="flex flex-col justify-between gap-1 py-4 sm:flex-row sm:items-center"><dt class="text-xs font-semibold text-slate-700">Langue de l’interface</dt><dd class="inline-flex items-center gap-2 text-xs text-slate-500"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Français</dd></div>
            <div class="flex flex-col justify-between gap-1 py-4 sm:flex-row sm:items-center"><dt class="text-xs font-semibold text-slate-700">Fuseau horaire</dt><dd class="text-xs text-slate-500">{{ config('app.timezone') }}</dd></div>
            <div class="flex flex-col justify-between gap-1 py-4 sm:flex-row sm:items-center"><dt class="text-xs font-semibold text-slate-700">Base de données</dt><dd class="text-xs capitalize text-slate-500">{{ config('database.default') }}</dd></div>
            <div class="flex flex-col justify-between gap-1 py-4 sm:flex-row sm:items-center"><dt class="text-xs font-semibold text-slate-700">Authentification API</dt><dd class="inline-flex items-center gap-2 text-xs text-slate-500"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Laravel Sanctum</dd></div>
        </dl>
    </section>
    <section class="card p-5 md:p-6">
        <div class="flex items-start gap-4"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><x-icon name="shield"/></span><div class="min-w-0 flex-1"><h2 class="text-sm font-bold text-slate-900">Sécurité et accès</h2><p class="mt-1 max-w-2xl text-xs leading-5 text-slate-500">Votre rôle détermine les actions disponibles. Les tickets clients et les notes internes sont contrôlés côté serveur, indépendamment de l’interface.</p><a href="{{ route('profile.edit') }}" class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-teal-700 transition hover:text-teal-900">Gérer mon profil et mon mot de passe <x-icon name="arrow" class="h-3.5 w-3.5"/></a></div></div>
    </section>
    @if(auth()->user()->hasRole('admin'))
        <section class="grid gap-4 md:grid-cols-2">
            <a href="{{ route('users.index') }}" class="card group flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:border-teal-200 hover:shadow-md"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700"><x-icon name="users"/></span><span class="flex-1"><span class="block text-xs font-bold text-slate-800">Utilisateurs & rôles</span><span class="mt-1 block text-[10px] text-slate-500">Gérer les accès de l’équipe</span></span><x-icon name="arrow" class="h-4 w-4 text-slate-300 transition group-hover:text-teal-700"/></a>
            <a href="{{ route('categories.index') }}" class="card group flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:border-teal-200 hover:shadow-md"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700"><x-icon name="layers"/></span><span class="flex-1"><span class="block text-xs font-bold text-slate-800">Catégories</span><span class="mt-1 block text-[10px] text-slate-500">Organiser les tickets</span></span><x-icon name="arrow" class="h-4 w-4 text-slate-300 transition group-hover:text-teal-700"/></a>
        </section>
    @endif
</div>
@endsection
