@extends('layouts.app')
@section('title', request('scope') === 'mine' ? 'Mes tickets' : 'Tickets')
@section('breadcrumb', request('scope') === 'mine' ? 'Mes tickets' : 'Tickets')
@section('content')
<div class="tickets-page animate-rise-in space-y-6">
    @php
        $isMine = request('scope') === 'mine';
        $hasFilters = request()->filled('q')
            || request()->filled('status')
            || request()->filled('priority')
            || request()->filled('category')
            || request()->filled('agent');
        $resetUrl = route('tickets.index', $isMine ? ['scope' => 'mine'] : []);
    @endphp

    <header class="tickets-page-header flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div class="min-w-0">
            <div class="page-kicker">{{ $isMine ? 'Votre espace de support' : 'Centre de support' }}</div>
            <h1 class="page-title">{{ $isMine ? 'Mes tickets' : 'Tous les tickets' }}</h1>
            <p class="page-description">
                {{ $tickets->total() }} ticket{{ $tickets->total() === 1 ? '' : 's' }}
                {{ $isMine ? 'dans votre espace personnel' : 'dans votre espace de support' }}
            </p>
        </div>
        <div class="tickets-page-actions flex flex-wrap gap-2">
            @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('tickets.export', request()->query()) }}" class="btn-secondary h-11 justify-center px-4 text-xs">
                    <x-icon name="download" class="h-4 w-4"/>
                    Exporter CSV
                </a>
            @endif
            @can('create', \App\Models\Ticket::class)
                <a href="{{ route('tickets.create') }}" class="btn-primary h-11 justify-center px-4 text-xs">
                    <x-icon name="plus" class="h-4 w-4"/>
                    Nouveau ticket
                </a>
            @endcan
        </div>
    </header>

    <div class="tickets-tabs-row flex flex-wrap items-center justify-between gap-3">
        <nav class="tickets-tabs" aria-label="Navigation dans les tickets">
            <a href="{{ route('tickets.index') }}" class="tickets-tab {{ $isMine ? '' : 'tickets-tab-active' }}" @if(!$isMine) aria-current="page" @endif>
                <x-icon name="inbox" class="h-4 w-4"/>
                Tous les tickets
            </a>
            <a href="{{ route('tickets.index', ['scope' => 'mine']) }}" class="tickets-tab {{ $isMine ? 'tickets-tab-active' : '' }}" @if($isMine) aria-current="page" @endif>
                <x-icon name="ticket" class="h-4 w-4"/>
                Mes tickets
            </a>
        </nav>
        <p class="tickets-tabs-meta hidden items-center gap-1.5 text-[10px] text-slate-400 sm:flex">
            <x-icon name="activity" class="h-3.5 w-3.5"/>
            Statuts et priorités à jour
        </p>
    </div>

    <form method="GET" class="card tickets-filter-card">
        @if($isMine)
            <input type="hidden" name="scope" value="mine">
        @endif
        <div class="tickets-filter-fields {{ auth()->user()->hasRole('admin') ? 'has-agent-filter' : '' }}">
            <div class="tickets-filter-search-wrap">
                <label for="ticket-search" class="sr-only">Rechercher par sujet, référence ou description</label>
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"/>
                <input id="ticket-search" class="form-input tickets-filter-search h-11 pl-10 text-xs" type="search" name="q" value="{{ request('q') }}" placeholder="Sujet, référence, description…">
            </div>

            <div>
                <label for="ticket-status" class="sr-only">Filtrer par statut</label>
                <select id="ticket-status" name="status" aria-label="Filtrer par statut" class="form-select tickets-filter-select h-11 text-xs">
                    <option value="">Tous les statuts</option>
                    @foreach(\App\Models\Ticket::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="ticket-priority" class="sr-only">Filtrer par priorité</label>
                <select id="ticket-priority" name="priority" aria-label="Filtrer par priorité" class="form-select tickets-filter-select h-11 text-xs">
                    <option value="">Toutes les priorités</option>
                    @foreach(\App\Models\Ticket::PRIORITIES as $key => $label)
                        <option value="{{ $key }}" @selected(request('priority') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="ticket-category" class="sr-only">Filtrer par catégorie</label>
                <select id="ticket-category" name="category" aria-label="Filtrer par catégorie" class="form-select tickets-filter-select h-11 text-xs">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            @if(auth()->user()->hasRole('admin'))
                <div>
                    <label for="ticket-agent" class="sr-only">Filtrer par agent</label>
                    <select id="ticket-agent" name="agent" aria-label="Filtrer par agent" class="form-select tickets-filter-select h-11 text-xs">
                        <option value="">Tous les agents</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" @selected((string) request('agent') === (string) $agent->id)>{{ $agent->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>

        <div class="tickets-filter-actions">
            <p class="tickets-filter-hint">
                <x-icon name="filter" class="h-3.5 w-3.5"/>
                Affinez la liste selon vos critères
            </p>
            <div class="flex items-center gap-2">
                <a href="{{ $resetUrl }}" class="btn-secondary h-10 justify-center px-4 text-xs">Effacer</a>
                <button type="submit" class="btn-primary h-10 justify-center px-4 text-xs">
                    <x-icon name="filter" class="h-4 w-4"/>
                    Filtrer
                </button>
            </div>
        </div>
    </form>

    <section class="card tickets-list-card">
        <div class="tickets-list-header">
            <div class="tickets-list-heading">
                <span class="tickets-list-icon"><x-icon name="ticket" class="h-4 w-4"/></span>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Liste des demandes</h2>
                    <p class="mt-1 text-[10px] text-slate-400">Triées par dernière mise à jour</p>
                </div>
            </div>
            <span class="tickets-result-count">
                <span class="tickets-result-indicator"></span>
                <strong>{{ $tickets->total() }}</strong>
                résultat{{ $tickets->total() === 1 ? '' : 's' }}
            </span>
        </div>

        @if($tickets->isEmpty())
            <div class="tickets-empty-state">
                <div class="tickets-empty-illustration"><x-icon name="inbox" class="h-7 w-7"/></div>
                <p class="tickets-empty-kicker">{{ $isMine ? 'VOTRE ESPACE PERSONNEL' : 'CENTRE DE SUPPORT' }}</p>
                <h3>Aucun ticket trouvé</h3>
                <p class="tickets-empty-description">
                    @if($hasFilters)
                        Aucun ticket ne correspond à ces critères. Essayez de modifier ou de réinitialiser vos filtres.
                    @elseif($isMine)
                        Vos demandes apparaîtront ici. Créez un ticket pour obtenir l’aide de notre équipe.
                    @else
                        Aucune demande n’est disponible dans cet espace pour le moment.
                    @endif
                </p>
                <div class="tickets-empty-actions">
                    @if($hasFilters)
                        <a href="{{ $resetUrl }}" class="btn-secondary h-11 justify-center px-4 text-xs">
                            Réinitialiser les filtres
                        </a>
                    @endif
                    @can('create', \App\Models\Ticket::class)
                        <a href="{{ route('tickets.create') }}" class="btn-primary h-11 justify-center px-4 text-xs">
                            <x-icon name="plus" class="h-4 w-4"/>
                            Nouvelle demande
                        </a>
                    @endcan
                </div>
            </div>
        @else
            <div class="tickets-mobile-list xl:hidden">
                @foreach($tickets as $ticket)
                    <a href="{{ route('tickets.show', $ticket) }}" class="ticket-mobile-row">
                        <div class="ticket-mobile-heading">
                            <span class="ticket-mobile-icon"><x-icon name="ticket" class="h-4 w-4"/></span>
                            <div class="min-w-0 flex-1">
                                <p class="font-mono text-[9px] font-semibold tracking-wide text-slate-400">
                                    {{ $ticket->reference }} <span class="text-slate-300">· #{{ $ticket->id }}</span>
                                </p>
                                <h3 class="mt-1 truncate text-sm font-semibold text-slate-800">{{ $ticket->title }}</h3>
                            </div>
                            <x-icon name="arrow" class="ticket-mobile-arrow h-4 w-4 shrink-0"/>
                        </div>

                        <div class="ticket-mobile-badges">
                            @include('tickets.partials.status', ['status' => $ticket->status])
                            @include('tickets.partials.priority', ['priority' => $ticket->priority])
                            @if($ticket->isOverdue())
                                <span class="status-badge bg-rose-50 text-rose-700">En retard</span>
                            @endif
                        </div>

                        <div class="ticket-mobile-meta">
                            <div class="min-w-0">
                                <span class="ticket-mobile-label">Client</span>
                                <span class="ticket-mobile-value">{{ $ticket->requester->name }}</span>
                            </div>
                            <div class="min-w-0">
                                <span class="ticket-mobile-label">Agent assigné</span>
                                <span class="ticket-mobile-value">{{ $ticket->assignedAgent?->name ?? 'Non assigné' }}</span>
                            </div>
                        </div>

                        <div class="ticket-mobile-footer">
                            <span class="inline-flex min-w-0 items-center gap-1.5 truncate text-[10px] text-slate-500">
                                <span class="h-2 w-2 shrink-0 rounded-full" style="background-color: {{ $ticket->category->color }}"></span>
                                {{ $ticket->category->name }}
                            </span>
                            <span class="shrink-0 text-[10px] font-medium text-slate-400">{{ $ticket->created_at->format('d/m/Y') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="tickets-table-wrap hidden xl:block">
                <table class="tickets-table w-full min-w-[1030px]">
                    <thead>
                        <tr class="table-head">
                            <th class="w-[28%] px-5 py-3.5">Demande</th>
                            <th class="px-4 py-3.5">Statut</th>
                            <th class="px-4 py-3.5">Priorité</th>
                            <th class="px-4 py-3.5">Client</th>
                            <th class="px-4 py-3.5">Agent assigné</th>
                            <th class="px-4 py-3.5">Catégorie</th>
                            <th class="px-4 py-3.5">Date</th>
                            <th class="px-5 py-3.5"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                            <tr>
                                <td class="max-w-[300px] px-5 py-4">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="ticket-table-title">{{ $ticket->title }}</a>
                                    <span class="mt-1 block truncate font-mono text-[9px] text-slate-400">{{ $ticket->reference }} · #{{ $ticket->id }}</span>
                                    @if($ticket->isOverdue())
                                        <span class="mt-1 inline-flex items-center gap-1 text-[9px] font-semibold text-rose-600">
                                            <x-icon name="alert" class="h-3 w-3"/>
                                            En retard
                                        </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">@include('tickets.partials.status', ['status' => $ticket->status])</td>
                                <td class="whitespace-nowrap px-4 py-4">@include('tickets.partials.priority', ['priority' => $ticket->priority])</td>
                                <td class="px-4 py-4"><span class="block max-w-[110px] truncate text-[11px] font-medium text-slate-700">{{ $ticket->requester->name }}</span></td>
                                <td class="px-4 py-4"><span class="block max-w-[120px] truncate text-[11px] text-slate-600">{{ $ticket->assignedAgent?->name ?? 'Non assigné' }}</span></td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center gap-2 whitespace-nowrap text-[10px] text-slate-600">
                                        <span class="h-2 w-2 rounded-full" style="background-color: {{ $ticket->category->color }}"></span>
                                        {{ $ticket->category->name }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <span class="text-[10px] font-medium text-slate-600">{{ $ticket->created_at->format('d/m/Y') }}</span>
                                    <span class="mt-0.5 block text-[9px] text-slate-400">{{ $ticket->created_at->format('H:i') }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="ticket-open-link">
                                        Ouvrir
                                        <x-icon name="arrow" class="h-3 w-3"/>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($tickets->hasPages())
                <div class="tickets-pagination">
                    <span class="text-[10px] text-slate-400">
                        Affichage de {{ $tickets->firstItem() }} à {{ $tickets->lastItem() }} sur {{ $tickets->total() }} tickets
                    </span>
                    <div class="tickets-page-links">{{ $tickets->links() }}</div>
                </div>
            @endif
        @endif
    </section>
</div>
@endsection
