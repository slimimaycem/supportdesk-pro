<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1733">
    <title>@yield('title', 'Espace de travail') � SupportDesk Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">
    <div class="min-h-screen lg:flex">
        <aside id="sidebar" aria-label="Navigation principale" class="app-sidebar fixed inset-y-0 left-0 z-40 flex w-[252px] -translate-x-full flex-col border-r border-slate-800/80 text-slate-300 shadow-2xl shadow-slate-950/15 transition-[width,transform] duration-300 lg:sticky lg:top-0 lg:h-screen lg:shrink-0 lg:translate-x-0 lg:shadow-none">
            <div class="sidebar-brand flex h-[78px] shrink-0 items-center border-b border-white/[.07] px-5">
                <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
                    <span class="brand-mark flex h-10 w-10 shrink-0 items-center justify-center rounded-[14px] text-white"><x-icon name="ticket" class="h-5 w-5"/></span>
                    <span class="sidebar-label min-w-0"><span class="block text-[16px] font-bold tracking-tight text-white">SupportDesk<span class="text-teal-300"> Pro</span></span><span class="mt-0.5 block text-[9px] font-semibold uppercase tracking-[.17em] text-slate-500">Support intelligent</span></span>
                </a>
            </div>

            <div class="sidebar-nav flex-1 overflow-y-auto px-3 py-6">
                <p class="sidebar-section-title mb-2 px-3 text-[9px] font-bold uppercase tracking-[.18em] text-slate-500">Espace de travail</p>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}" title="Tableau de bord" class="sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : '' }}"><x-icon name="grid"/><span class="sidebar-label">Tableau de bord</span></a>
                    <a href="{{ route('tickets.index') }}" aria-current="{{ request()->routeIs('tickets.index', 'tickets.show') && request('scope') !== 'mine' ? 'page' : 'false' }}" title="Tous les tickets" class="sidebar-link {{ request()->routeIs('tickets.index', 'tickets.show') && request('scope') !== 'mine' ? 'sidebar-link-active' : '' }}"><x-icon name="ticket"/><span class="sidebar-label">Tickets</span></a>
                    <a href="{{ route('tickets.index', ['scope' => 'mine']) }}" aria-current="{{ request('scope') === 'mine' ? 'page' : 'false' }}" title="Mes tickets" class="sidebar-link {{ request('scope') === 'mine' ? 'sidebar-link-active' : '' }}"><x-icon name="inbox"/><span class="sidebar-label">Mes tickets</span></a>
                    @can('create', \App\Models\Ticket::class)
                        <a href="{{ route('tickets.create') }}" aria-current="{{ request()->routeIs('tickets.create') ? 'page' : 'false' }}" title="Nouvelle demande" class="sidebar-link {{ request()->routeIs('tickets.create') ? 'sidebar-link-active' : '' }}"><x-icon name="plus"/><span class="sidebar-label">Nouvelle demande</span></a>
                    @endcan
                    <a href="{{ route('articles.index') }}" aria-current="{{ request()->routeIs('articles.index', 'articles.show') ? 'page' : 'false' }}" title="Base de connaissances" class="sidebar-link {{ request()->routeIs('articles.index', 'articles.show') ? 'sidebar-link-active' : '' }}"><x-icon name="book"/><span class="sidebar-label">Base de connaissances</span></a>
                </nav>

                @if(auth()->user()->hasRole('admin'))
                    <p class="sidebar-section-title mb-2 mt-8 px-3 text-[9px] font-bold uppercase tracking-[.18em] text-slate-500">Gestion</p>
                    <nav class="space-y-1">
                        <a href="{{ route('users.index', ['role' => 'agent']) }}" aria-current="{{ request()->routeIs('users.*') && request('role') === 'agent' ? 'page' : 'false' }}" title="Agents" class="sidebar-link {{ request()->routeIs('users.*') && request('role') === 'agent' ? 'sidebar-link-active' : '' }}"><x-icon name="users"/><span class="sidebar-label">Agents</span></a>
                        <a href="{{ route('users.index') }}" aria-current="{{ request()->routeIs('users.*') && request('role') !== 'agent' ? 'page' : 'false' }}" title="Utilisateurs" class="sidebar-link {{ request()->routeIs('users.*') && request('role') !== 'agent' ? 'sidebar-link-active' : '' }}"><x-icon name="user-cog"/><span class="sidebar-label">Utilisateurs</span></a>
                        <a href="{{ route('categories.index') }}" aria-current="{{ request()->routeIs('categories.*') ? 'page' : 'false' }}" title="Catégories" class="sidebar-link {{ request()->routeIs('categories.*') ? 'sidebar-link-active' : '' }}"><x-icon name="layers"/><span class="sidebar-label">Catégories</span></a>
                        <a href="{{ route('reports.index') }}" aria-current="{{ request()->routeIs('reports.*') ? 'page' : 'false' }}" title="Rapports" class="sidebar-link {{ request()->routeIs('reports.*') ? 'sidebar-link-active' : '' }}"><x-icon name="chart"/><span class="sidebar-label">Rapports</span></a>
                        <a href="{{ route('articles.manage') }}" aria-current="{{ request()->routeIs('articles.manage', 'articles.create', 'articles.edit') ? 'page' : 'false' }}" title="Gestion de la base" class="sidebar-link {{ request()->routeIs('articles.manage', 'articles.create', 'articles.edit') ? 'sidebar-link-active' : '' }}"><x-icon name="book"/><span class="sidebar-label">Gestion des articles</span></a>
                    </nav>
                @endif

                <p class="sidebar-section-title mb-2 mt-8 px-3 text-[9px] font-bold uppercase tracking-[.18em] text-slate-500">Mon espace</p>
                <nav class="space-y-1">
                    <a href="{{ route('profile.edit') }}" aria-current="{{ request()->routeIs('profile.*') ? 'page' : 'false' }}" title="Mon profil" class="sidebar-link {{ request()->routeIs('profile.*') ? 'sidebar-link-active' : '' }}"><x-icon name="user"/><span class="sidebar-label">Mon profil</span></a>
                    <a href="{{ route('settings.index') }}" aria-current="{{ request()->routeIs('settings.*') ? 'page' : 'false' }}" title="Paramètres" class="sidebar-link {{ request()->routeIs('settings.*') ? 'sidebar-link-active' : '' }}"><x-icon name="settings"/><span class="sidebar-label">Paramètres</span></a>
                </nav>
            </div>

            <div class="sidebar-footer shrink-0 border-t border-white/[.07] p-3">
                <a href="{{ route('articles.index') }}" class="sidebar-help mb-3 flex items-center gap-3 rounded-xl border p-3 transition">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-teal-500/10 text-teal-300"><x-icon name="lifebuoy" class="h-[18px] w-[18px]"/></span>
                    <span class="sidebar-label min-w-0"><span class="block text-[11px] font-semibold text-slate-200">Besoin d’aide ?</span><span class="mt-0.5 block truncate text-[10px] text-slate-500">Explorez le centre de ressources</span></span>
                </a>
                <div class="sidebar-user flex items-center gap-3 rounded-xl px-2 py-2">
                        <a href="{{ route('profile.edit') }}" class="brand-mark flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white ring-2 ring-white/10" aria-label="Ouvrir mon profil">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</a>
                    <a href="{{ route('profile.edit') }}" class="profile-details min-w-0 flex-1"><span class="block truncate text-xs font-semibold text-slate-100">{{ auth()->user()->name }}</span><span class="mt-0.5 block text-[10px] capitalize text-slate-500">{{ ['admin' => 'Administrateur', 'agent' => 'Agent support', 'client' => 'Client'][auth()->user()->role] }}</span></a>
                    <form class="profile-details" method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg p-2 text-slate-500 transition hover:bg-white/[.07] hover:text-white" title="Se déconnecter" aria-label="Se déconnecter"><x-icon name="logout" class="h-4 w-4"/></button></form>
                </div>
            </div>
        </aside>

        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-slate-950/55 backdrop-blur-[2px] lg:hidden"></div>
        <main class="min-w-0 flex-1">
            <header class="workspace-topbar sticky top-0 z-20 flex h-[72px] items-center justify-between border-b px-4 backdrop-blur-xl md:px-8">
                <div class="flex min-w-0 flex-1 items-center gap-3">
                    <button id="menu-toggle" class="rounded-xl p-2.5 text-slate-500 transition hover:bg-white hover:text-slate-800 lg:hidden" aria-label="Ouvrir le menu" aria-expanded="false"><x-icon name="menu"/></button>
                    <button id="sidebar-collapse-toggle" class="hidden rounded-xl p-2.5 text-slate-500 transition hover:bg-white hover:text-slate-800 lg:inline-flex" aria-label="Réduire le menu" aria-expanded="true" title="Réduire le menu"><x-icon name="panel" class="h-[18px] w-[18px]"/></button>
                    <form method="GET" action="{{ route('tickets.index') }}" class="relative hidden w-[min(48vw,540px)] md:block">
                        <x-icon name="search" class="absolute left-3.5 top-1/2 h-[17px] w-[17px] -translate-y-1/2 text-slate-400"/>
                        <input id="global-search" type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher un ticket ou une référence…" class="workspace-search h-10 w-full rounded-full border pl-10 pr-16 text-xs text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-teal-400 focus:bg-white focus:ring-4 focus:ring-teal-50">
                        <kbd class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-md border border-slate-200 bg-white px-1.5 py-0.5 text-[9px] font-medium text-slate-400">Ctrl K</kbd>
                    </form>
                </div>
                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('tickets.index') }}" class="rounded-xl p-2.5 text-slate-500 transition hover:bg-white hover:text-slate-800 md:hidden" title="Rechercher un ticket" aria-label="Rechercher un ticket"><x-icon name="search" class="h-[18px] w-[18px]"/></a>
                    <a href="{{ route('tickets.index', ['priority' => 'urgent']) }}" class="relative rounded-xl border border-slate-200/80 bg-white/80 p-2.5 text-slate-500 transition hover:border-teal-200 hover:bg-white hover:text-teal-700" title="{{ $urgentAlertCount }} ticket{{ $urgentAlertCount === 1 ? '' : 's' }} urgent{{ $urgentAlertCount === 1 ? '' : 's' }}" aria-label="Voir les {{ $urgentAlertCount }} tickets urgents"><x-icon name="bell" class="h-[18px] w-[18px]"/>@if($urgentAlertCount > 0)<span class="absolute -right-1 -top-1 flex h-[17px] min-w-[17px] items-center justify-center rounded-full border-2 border-[#f7f8ff] bg-rose-500 px-1 text-[8px] font-bold text-white">{{ $urgentAlertCount > 9 ? '9+' : $urgentAlertCount }}</span>@endif</a>
                    <span class="hidden h-7 w-px bg-slate-200 sm:block"></span>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-xl p-1.5 pr-2 transition hover:bg-white/80">
                        <span class="brand-mark flex h-8 w-8 items-center justify-center rounded-full text-[11px] font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="hidden text-left sm:block"><span class="block max-w-32 truncate text-[11px] font-semibold text-slate-800">{{ auth()->user()->name }}</span><span class="mt-0.5 block text-[10px] text-slate-400">{{ ['admin' => 'Admin', 'agent' => 'Agent', 'client' => 'Client'][auth()->user()->role] }}</span></span>
                    </a>
                </div>
            </header>

            <div class="workspace-content">
                @if(session('success'))
                    <div class="flash-message mb-5 flex items-center gap-3 rounded-2xl border border-teal-200/80 bg-white px-4 py-3.5 text-sm text-slate-700 shadow-sm shadow-teal-900/[.03]" role="status"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-teal-50 text-teal-700"><x-icon name="check" class="h-4 w-4"/></span><span class="flex-1">{{ session('success') }}</span><button type="button" class="rounded-lg p-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" onclick="this.parentElement.remove()" aria-label="Fermer">×</button></div>
                @endif
                @if($errors->any())
                    <div class="mb-5 flex gap-3 rounded-2xl border border-rose-200/80 bg-white px-4 py-3.5 text-sm text-rose-800 shadow-sm" role="alert"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-rose-50"><x-icon name="alert" class="h-4 w-4"/></span><div><p class="font-semibold">Vérifiez les informations saisies</p><ul class="mt-1 list-inside list-disc text-xs leading-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
