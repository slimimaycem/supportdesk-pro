@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('breadcrumb', 'Tableau de bord')
@section('content')
@php
    $maxWeekly = max(1, $weekly->max('count'));
    $priorityTotal = max(1, $priorityCounts->sum());
    $categoryTotal = (int) $categoryCounts->sum('total');
    $categoryOffset = 0;
    $categoryGradientStops = [];
    foreach ($categoryCounts as $categoryItem) {
        $nextOffset = $categoryOffset + ($categoryItem->total / max(1, $categoryTotal) * 360);
        $categoryGradientStops[] = $categoryItem->category->color.' '.round($categoryOffset, 2).'deg '.round($nextOffset, 2).'deg';
        $categoryOffset = $nextOffset;
    }
    $categoryDonut = $categoryGradientStops
        ? 'conic-gradient('.implode(', ', $categoryGradientStops).')'
        : 'conic-gradient(#e7ecf6 0deg 360deg)';
    $weeklyPoints = $weekly->values()->map(function (array $day, int $index) use ($weekly, $maxWeekly): array {
        return [
            'x' => round(36 + ($index * (548 / max(1, $weekly->count() - 1))), 2),
            'y' => round(164 - (($day['count'] / $maxWeekly) * 112), 2),
            'count' => $day['count'],
            'label' => $day['label'],
        ];
    });
    $linePath = $weeklyPoints->reduce(function (string $path, array $point, int $index) use ($weeklyPoints): string {
        if ($index === 0) {
            return sprintf('M %.2f %.2f', $point['x'], $point['y']);
        }

        $previous = $weeklyPoints->get($index - 1);
        $middle = ($previous['x'] + $point['x']) / 2;

        return $path.sprintf(' C %.2f %.2f, %.2f %.2f, %.2f %.2f', $middle, $previous['y'], $middle, $point['y'], $point['x'], $point['y']);
    }, '');
    $areaPath = $weeklyPoints->isEmpty()
        ? ''
        : $linePath.' L '.$weeklyPoints->last()['x'].' 168 L '.$weeklyPoints->first()['x'].' 168 Z';
    $eventLabels = [
        'created' => 'Ticket créé',
        'status_changed' => 'Statut modifié',
        'assigned' => 'Ticket assigné',
        'comment_added' => 'Réponse publiée',
        'internal_note_added' => 'Note interne ajoutée',
        'updated' => 'Ticket mis à jour',
    ];
@endphp
<div class="animate-rise-in space-y-5 lg:space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="page-kicker mb-2">Vue d’ensemble · {{ now()->translatedFormat('l d F') }}</p>
            <h1 class="page-title">Bonjour, {{ explode(' ', auth()->user()->name)[0] }} <span class="text-teal-500">✦</span></h1>
            <p class="page-description">{{ auth()->user()->hasRole('admin') ? 'Voici le résumé de votre activité support.' : (auth()->user()->hasRole('agent') ? 'Voici le suivi de vos demandes assignées.' : 'Retrouvez ici l’avancement de vos demandes.') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white/80 px-3 py-2.5 text-[11px] font-semibold text-slate-600"><x-icon name="calendar" class="h-4 w-4 text-slate-400"/>{{ now()->translatedFormat('d F Y') }}</span>
            <a href="{{ route('tickets.index', ['priority' => 'urgent']) }}" class="btn-secondary"><x-icon name="bell" class="h-4 w-4"/>Urgences</a>
            @can('create', \App\Models\Ticket::class)<a href="{{ route('tickets.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4"/>Créer un ticket</a>@endcan
        </div>
    </div>

    <section class="dashboard-metrics grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6" aria-label="Indicateurs clés">
        @foreach([
            ['Total tickets', $total, 'ticket', 'blue', 'Portefeuille suivi'],
            ['Ouverts', $open, 'inbox', 'sky', 'À prendre en charge'],
            ['En cours', $inProgress, 'clock', 'teal', 'En traitement'],
            ['Résolus', $resolved, 'check', 'teal', 'Résolution terminée'],
            ['Urgents', $urgent, 'spark', 'rose', 'Action prioritaire'],
            ['En retard', $overdue, 'alert', 'orange', 'Échéance dépassée'],
        ] as [$label, $value, $icon, $tone, $caption])
            @php($share = $total > 0 ? min(100, round(($value / $total) * 100)) : 0)
            <article class="stat-card stat-card-{{ $tone }}">
                <div class="relative z-10 flex items-start justify-between gap-2"><span class="text-[11px] font-semibold text-slate-600">{{ $label }}</span><span class="stat-card-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-xl"><x-icon name="{{ $icon }}" class="h-[18px] w-[18px]"/></span></div>
                <p class="relative z-10 mt-3 text-[30px] font-bold leading-none tracking-tight text-slate-950">{{ $value }}</p>
                <div class="relative z-10 mt-3 flex items-center gap-2"><div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-100"><span class="block h-full rounded-full transition-all duration-500" style="width: {{ $share }}%;background-color:var(--metric-tone)"></span></div><span class="text-[9px] font-semibold text-slate-400">{{ $share }}%</span></div>
                <p class="relative z-10 mt-1.5 truncate text-[9px] text-slate-400">{{ $caption }}</p>
            </article>
        @endforeach
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-12">
        <article class="card p-4 sm:p-5 md:col-span-2 xl:col-span-6">
            <div class="flex items-start justify-between gap-3">
                <div><h2 class="text-sm font-bold text-slate-900">Statistiques des tickets</h2><p class="mt-1 text-xs text-slate-500">Demandes créées sur les 7 derniers jours</p></div>
                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-slate-200/80 bg-white px-2.5 py-1.5 text-[10px] font-semibold text-slate-600"><span class="h-1.5 w-1.5 rounded-full bg-teal-500"></span>7 jours</span>
            </div>
            <div class="mt-3">
                <svg class="h-[205px] w-full overflow-visible" viewBox="0 0 620 205" preserveAspectRatio="none" role="img" aria-labelledby="tickets-chart-title tickets-chart-description">
                    <title id="tickets-chart-title">Volume des tickets sur sept jours</title>
                    <desc id="tickets-chart-description">Nombre de tickets créés par jour pendant la semaine écoulée.</desc>
                    <defs><linearGradient id="dashboard-area-fill" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#20b9b5" stop-opacity=".24"/><stop offset="100%" stop-color="#20b9b5" stop-opacity=".015"/></linearGradient></defs>
                    @foreach([0, .33, .66, 1] as $ratio)
                        @php($gridY = 164 - (112 * $ratio))
                        <line x1="36" y1="{{ $gridY }}" x2="592" y2="{{ $gridY }}" class="dashboard-chart-grid"/>
                        <text x="27" y="{{ $gridY + 3 }}" text-anchor="end" class="dashboard-chart-label">{{ (int) round($maxWeekly * $ratio) }}</text>
                    @endforeach
                    @if($weeklyPoints->isNotEmpty())
                        <path d="{{ $areaPath }}" fill="url(#dashboard-area-fill)"/>
                        <path d="{{ $linePath }}" fill="none" class="dashboard-chart-line"/>
                        @foreach($weeklyPoints as $point)
                            <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4" class="dashboard-chart-point"><title>{{ $point['count'] }} ticket{{ $point['count'] === 1 ? '' : 's' }}</title></circle>
                            <text x="{{ $point['x'] }}" y="197" text-anchor="middle" class="dashboard-chart-label">{{ $point['label'] }}</text>
                        @endforeach
                    @endif
                </svg>
            </div>
            <div class="mt-1 flex items-center justify-between border-t border-slate-100 pt-3 text-[10px] text-slate-400"><span>Activité quotidienne</span><a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1 font-semibold text-teal-700 transition hover:text-teal-900">Voir les rapports <x-icon name="arrow" class="h-3 w-3"/></a></div>
        </article>

        <article class="card p-4 sm:p-5 md:col-span-1 xl:col-span-3">
            <div class="flex items-start justify-between"><div><h2 class="text-sm font-bold text-slate-900">Par catégorie</h2><p class="mt-1 text-xs text-slate-500">Principaux motifs de contact</p></div><span class="rounded-xl bg-blue-50 p-2 text-blue-600"><x-icon name="layers" class="h-4 w-4"/></span></div>
            <div class="mt-5 flex items-center gap-4">
                <div class="category-donut relative flex h-[112px] w-[112px] shrink-0 items-center justify-center rounded-full" style="--category-donut: {{ $categoryDonut }}" role="img" aria-label="Répartition des tickets par catégorie">
                    <div class="flex h-[72px] w-[72px] flex-col items-center justify-center rounded-full bg-white shadow-inner"><span class="text-xl font-bold tracking-tight text-slate-900">{{ $categoryTotal }}</span><span class="text-[9px] text-slate-400">tickets</span></div>
                </div>
                <div class="min-w-0 flex-1 space-y-2.5">
                    @forelse($categoryCounts as $item)
                        <div class="flex min-w-0 items-center gap-2"><span class="h-2 w-2 shrink-0 rounded-full" style="background-color: {{ $item->category->color }}"></span><span class="min-w-0 flex-1 truncate text-[10px] font-medium text-slate-600">{{ $item->category->name }}</span><span class="shrink-0 text-[9px] font-semibold text-slate-500">{{ $categoryTotal ? (int) round(($item->total / $categoryTotal) * 100) : 0 }}%</span></div>
                    @empty
                        <p class="text-xs leading-5 text-slate-500">Les répartitions apparaîtront dès la création de tickets.</p>
                    @endforelse
                </div>
            </div>
            <p class="mt-4 border-t border-slate-100 pt-3 text-[10px] text-slate-400">Répartition parmi les catégories les plus actives</p>
        </article>

        <article class="card p-4 sm:p-5 md:col-span-1 xl:col-span-3">
            <div class="flex items-start justify-between"><div><h2 class="text-sm font-bold text-slate-900">Tickets urgents</h2><p class="mt-1 text-xs text-slate-500">{{ $urgent }} à traiter</p></div><a href="{{ route('tickets.index', ['priority' => 'urgent']) }}" class="inline-flex items-center gap-1 text-[10px] font-semibold text-teal-700 transition hover:text-teal-900">Tout voir <x-icon name="arrow" class="h-3 w-3"/></a></div>
            <div class="mt-4 space-y-2.5">
                @forelse($urgentTickets as $ticket)
                    @php($urgencyLabel = $ticket->isOverdue() ? 'En retard' : ($ticket->due_at?->diffForHumans() ?? 'Prioritaire'))
                    <a href="{{ route('tickets.show', $ticket) }}" class="group flex items-start gap-2.5 rounded-xl border border-slate-100 bg-slate-50/65 p-2.5 transition hover:border-rose-200 hover:bg-rose-50/60">
                        <span class="mt-0.5 rounded-md bg-rose-50 px-1.5 py-1 text-[8px] font-bold uppercase tracking-wide text-rose-700">Urgent</span>
                        <span class="min-w-0 flex-1"><span class="block truncate text-[10px] font-semibold text-slate-800 group-hover:text-rose-800">{{ $ticket->reference }} · {{ $ticket->title }}</span><span class="mt-1 block truncate text-[9px] text-slate-500">{{ $ticket->requester->name }} · {{ $urgencyLabel }}</span></span>
                    </a>
                @empty
                    <div class="flex min-h-28 flex-col items-center justify-center rounded-xl border border-dashed border-slate-200 px-4 text-center"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-50 text-emerald-700"><x-icon name="check" class="h-4 w-4"/></span><p class="mt-2 text-[11px] font-semibold text-slate-700">Aucune urgence</p><p class="mt-1 text-[9px] text-slate-400">La file de support est à jour.</p></div>
                @endforelse
            </div>
        </article>
    </section>

    <section class="grid gap-4 xl:grid-cols-12">
        <article class="card min-w-0 overflow-hidden xl:col-span-8">
            <div class="flex items-center justify-between gap-3 px-4 py-4 sm:px-5 sm:py-5"><div><h2 class="text-sm font-bold text-slate-900">Tickets récents</h2><p class="mt-1 text-xs text-slate-500">Les demandes mises à jour récemment</p></div><a href="{{ route('tickets.index') }}" class="inline-flex shrink-0 items-center gap-1 text-[10px] font-semibold text-teal-700 transition hover:text-teal-900">Tout voir <x-icon name="arrow" class="h-3.5 w-3.5"/></a></div>
            <div class="divide-y divide-slate-100 xl:hidden">
                @forelse($recentTickets as $ticket)
                    <a href="{{ route('tickets.show', $ticket) }}" class="group block p-4 transition hover:bg-slate-50/70">
                        <div class="flex items-start justify-between gap-3"><div class="min-w-0"><span class="font-mono text-[9px] font-semibold text-slate-400">{{ $ticket->reference }}</span><p class="mt-1 truncate text-xs font-semibold text-slate-800 group-hover:text-teal-800">{{ $ticket->title }}</p></div><x-icon name="arrow" class="mt-1 h-4 w-4 shrink-0 text-slate-300 group-hover:text-teal-700"/></div>
                        <div class="mt-3 flex flex-wrap items-center gap-2">@include('tickets.partials.status', ['status' => $ticket->status]) @include('tickets.partials.priority', ['priority' => $ticket->priority])</div>
                        <div class="mt-3 flex items-center justify-between gap-3 text-[10px]"><span class="min-w-0 truncate text-slate-500">{{ $ticket->requester->name }} · {{ $ticket->category->name }}</span><span class="shrink-0 text-slate-400">{{ $ticket->updated_at->diffForHumans() }}</span></div>
                    </a>
                @empty
                    <p class="px-5 py-12 text-center text-xs text-slate-500">Aucun ticket pour le moment.</p>
                @endforelse
            </div>
            <div class="hidden overflow-x-auto xl:block">
                <table class="w-full min-w-[680px]">
                    <thead><tr class="table-head"><th class="px-4 py-3 sm:px-5">Ticket</th><th class="px-3 py-3">Client</th><th class="px-3 py-3">Agent</th><th class="px-3 py-3">Priorité</th><th class="px-3 py-3">Statut</th><th class="px-4 py-3">Actualisé</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentTickets as $ticket)
                            <tr class="group transition hover:bg-slate-50/80"><td class="px-4 py-3 sm:px-5"><a href="{{ route('tickets.show', $ticket) }}" class="block max-w-[190px] truncate text-[11px] font-semibold text-slate-800 transition group-hover:text-teal-700">{{ $ticket->title }}</a><span class="mt-1 block truncate text-[9px] text-slate-400">{{ $ticket->reference }} · {{ $ticket->category->name }}</span></td><td class="max-w-[100px] truncate px-3 py-3 text-[10px] text-slate-600">{{ $ticket->requester->name }}</td><td class="max-w-[100px] truncate px-3 py-3 text-[10px] text-slate-600">{{ $ticket->assignedAgent?->name ?? '—' }}</td><td class="px-3 py-3">@include('tickets.partials.priority', ['priority' => $ticket->priority])</td><td class="px-3 py-3">@include('tickets.partials.status', ['status' => $ticket->status])</td><td class="whitespace-nowrap px-4 py-3 text-[9px] text-slate-400">{{ $ticket->updated_at->diffForHumans() }}</td></tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-12 text-center text-xs text-slate-500">Aucun ticket pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="card p-4 sm:p-5 xl:col-span-4">
            <div class="flex items-start justify-between"><div><h2 class="text-sm font-bold text-slate-900">Activité récente</h2><p class="mt-1 text-xs text-slate-500">Dernières actions sur les demandes</p></div><span class="rounded-xl bg-cyan-50 p-2 text-cyan-700"><x-icon name="activity" class="h-4 w-4"/></span></div>
            <div class="mt-5 space-y-4">
                @forelse($activities as $activity)
                    <div class="flex gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $activity->event === 'created' ? 'bg-blue-50 text-blue-700' : ($activity->event === 'status_changed' ? 'bg-emerald-50 text-emerald-700' : 'bg-violet-50 text-violet-700') }}"><x-icon name="{{ $activity->event === 'created' ? 'plus' : ($activity->event === 'status_changed' ? 'check' : 'message') }}" class="h-3.5 w-3.5"/></span>
                        <div class="min-w-0 flex-1"><p class="truncate text-[11px] font-semibold text-slate-700">{{ $eventLabels[$activity->event] ?? 'Activité ticket' }}</p><p class="mt-0.5 truncate text-[10px] text-slate-500">{{ $activity->ticket->reference }} · {{ $activity->ticket->title }}</p><p class="mt-1 text-[9px] text-slate-400">{{ $activity->user?->name ?? 'Système' }} · {{ $activity->created_at->diffForHumans() }}</p></div>
                    </div>
                @empty<p class="py-5 text-center text-xs text-slate-500">Les activités apparaîtront ici.</p>@endforelse
            </div>
        </article>
    </section>

    <section class="grid gap-4 {{ auth()->user()->hasRole('admin') ? 'md:grid-cols-2 2xl:grid-cols-3' : 'md:grid-cols-2' }}">
        <article class="card p-5">
            <div class="flex items-start justify-between"><div><h2 class="text-sm font-bold text-slate-900">Répartition par priorité</h2><p class="mt-1 text-xs text-slate-500">Part des demandes suivies</p></div><span class="rounded-xl bg-rose-50 p-2 text-rose-600"><x-icon name="spark" class="h-4 w-4"/></span></div>
            <div class="mt-5 space-y-4">
                @foreach(['urgent' => ['Urgente', 'bg-rose-500', 'text-rose-700'], 'medium' => ['Moyenne', 'bg-amber-400', 'text-amber-700'], 'low' => ['Faible', 'bg-slate-400', 'text-slate-600']] as $key => [$label, $bar, $text])
                    @php($priorityValue = (int) ($priorityCounts[$key] ?? 0))
                    <div><div class="mb-1.5 flex items-center justify-between text-[11px]"><span class="font-medium text-slate-600">{{ $label }}</span><span class="font-semibold {{ $text }}">{{ $priorityValue }} <span class="font-normal text-slate-400">· {{ (int) round($priorityValue / $priorityTotal * 100) }}%</span></span></div><div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="{{ $bar }} h-full rounded-full transition-all" style="width: {{ ($priorityValue / $priorityTotal) * 100 }}%"></div></div></div>
                @endforeach
            </div>
        </article>

        @if(auth()->user()->hasRole('admin'))
            <article class="card p-5">
                <div class="flex items-start justify-between"><div><h2 class="text-sm font-bold text-slate-900">Charge de l’équipe</h2><p class="mt-1 text-xs text-slate-500">Tickets actifs par agent</p></div><a href="{{ route('users.index', ['role' => 'agent']) }}" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-50 hover:text-teal-700" aria-label="Voir les agents"><x-icon name="arrow" class="h-4 w-4"/></a></div>
                <div class="mt-4 space-y-3">
                    @forelse($workload as $agent)
                        <div class="flex items-center gap-3"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-50 text-[10px] font-bold text-sky-700">{{ strtoupper(substr($agent->name, 0, 1)) }}</span><div class="min-w-0 flex-1"><div class="mb-1 flex justify-between gap-2"><span class="truncate text-[11px] font-semibold text-slate-700">{{ $agent->name }}</span><span class="text-[10px] font-bold text-slate-600">{{ $agent->active_tickets_count }}</span></div><div class="h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-teal-500" style="width: {{ min(100, $agent->active_tickets_count * 10) }}%"></div></div></div></div>
                    @empty<p class="py-4 text-center text-xs text-slate-500">Aucun agent actif.</p>@endforelse
                </div>
            </article>
        @endif

        <article class="card overflow-hidden p-5">
            <div class="flex items-start justify-between"><div><p class="text-[10px] font-bold uppercase tracking-[.13em] text-teal-700">Résolution</p><h2 class="mt-1 text-sm font-bold text-slate-900">Délai moyen</h2></div><span class="rounded-xl bg-teal-50 p-2 text-teal-700"><x-icon name="clock" class="h-4 w-4"/></span></div>
            <p class="mt-5 text-[38px] font-bold leading-none tracking-tight text-slate-950">{{ $averageResolutionDays }} <span class="text-sm font-semibold text-slate-500">jours</span></p>
            <p class="mt-2 text-[10px] leading-5 text-slate-500">Entre la création et la résolution des demandes terminées.</p>
            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-[10px]"><span class="text-slate-500">Terminés <strong class="ml-1 text-slate-800">{{ $resolved + $closed }}</strong></span>@if(auth()->user()->hasRole('admin'))<a href="{{ route('reports.index') }}" class="font-semibold text-teal-700 hover:text-teal-900">Rapports <x-icon name="arrow" class="inline h-3 w-3"/></a>@endif</div>
        </article>
    </section>

</div>
@endsection
