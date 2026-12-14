@extends('layouts.app')
@section('title', 'Rapports')
@section('breadcrumb', 'Rapports')
@section('content')
@php
    $maxTrend = max(1, (int) $trend->max('count'));
    $maxCategoryCount = max(1, (int) $categories->max('total'));
    $maxAgentLoad = max(1, (int) $agents->max('active_tickets_count'));
    $priorityTotal = max(1, (int) $priorities->sum());
    $statusLabels = ['open' => 'Ouvert', 'in_progress' => 'En cours', 'pending' => 'En attente', 'resolved' => 'Résolu', 'closed' => 'Clos'];
@endphp
<div class="animate-rise-in space-y-6 lg:space-y-7">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div><div class="page-kicker">Analyse du support</div><h1 class="page-title">Rapports</h1><p class="page-description">Comprenez la charge et les tendances de votre équipe.</p></div>
        <form method="GET" class="flex items-center gap-2"><label for="period" class="sr-only">Période</label><select id="period" name="period" class="form-select h-10 w-40 text-xs">@foreach(['7' => '7 derniers jours', '30' => '30 derniers jours', '90' => '90 derniers jours', '365' => '12 derniers mois'] as $value => $label)<option value="{{ $value }}" @selected($period === (int) $value)>{{ $label }}</option>@endforeach</select><button class="btn-secondary h-10 px-3 text-xs">Appliquer</button></form>
    </div>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
        @foreach([['Nouveaux tickets', $total, 'ticket', 'text-blue-700 bg-blue-50'], ['Ouverts', $open, 'inbox', 'text-sky-700 bg-sky-50'], ['En cours', $inProgress, 'clock', 'text-teal-700 bg-teal-50'], ['Résolus', $resolved, 'check', 'text-emerald-700 bg-emerald-50'], ['Urgents', $urgent, 'alert', 'text-rose-700 bg-rose-50']] as [$label, $value, $icon, $style])
            <article class="stat-card"><div class="flex items-center justify-between"><span class="text-[11px] font-semibold text-slate-500">{{ $label }}</span><span class="flex h-8 w-8 items-center justify-center rounded-xl {{ $style }}"><x-icon name="{{ $icon }}" class="h-4 w-4"/></span></div><p class="mt-4 text-3xl font-bold tracking-tight text-slate-950">{{ $value }}</p><p class="mt-1 text-[10px] text-slate-400">Sur la période sélectionnée</p></article>
        @endforeach
    </section>

    <section class="grid gap-5 xl:grid-cols-[minmax(0,1.35fr)_minmax(280px,.8fr)]">
        <article class="card p-5 md:p-6">
            <div class="flex items-start justify-between"><div><h2 class="text-sm font-bold text-slate-900">Tendance des demandes</h2><p class="mt-1 text-xs text-slate-500">Volume de tickets créés pendant la période</p></div><span class="rounded-xl bg-teal-50 p-2 text-teal-700"><x-icon name="chart"/></span></div>
            <div class="mt-6 flex h-48 items-end gap-2 border-b border-slate-100 pb-2 sm:gap-3">
                @foreach($trend as $point)
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2"><span class="min-h-3 text-[9px] font-semibold text-slate-500">{{ $point['count'] ?: '' }}</span><div class="flex h-[128px] w-full items-end"><div class="mx-auto w-full max-w-[34px] rounded-t-md bg-gradient-to-t from-teal-700 to-teal-400 transition hover:from-teal-800" style="height: {{ max(7, ($point['count'] / $maxTrend) * 100) }}%"></div></div><span class="text-center text-[8px] font-medium leading-tight text-slate-400 sm:whitespace-nowrap">{{ $point['label'] }}</span></div>
                @endforeach
            </div>
            <p class="mt-3 text-[10px] text-slate-400">Créations regroupées par intervalle · {{ $period }} jours</p>
        </article>
        <article class="card p-5 md:p-6">
            <div class="flex items-start justify-between"><div><h2 class="text-sm font-bold text-slate-900">Priorités</h2><p class="mt-1 text-xs text-slate-500">Part des tickets par niveau</p></div><span class="rounded-xl bg-rose-50 p-2 text-rose-700"><x-icon name="spark"/></span></div>
            <div class="mt-5 space-y-4">
                @foreach(['urgent' => ['Urgente', 'bg-rose-500', 'text-rose-700'], 'medium' => ['Moyenne', 'bg-amber-400', 'text-amber-700'], 'low' => ['Faible', 'bg-slate-400', 'text-slate-600']] as $key => [$label, $bar, $text])
                    @php($priorityCount = (int) ($priorities[$key] ?? 0))
                    <div><div class="mb-1.5 flex justify-between text-[11px]"><span class="font-medium text-slate-600">{{ $label }}</span><span class="font-semibold {{ $text }}">{{ $priorityCount }} <span class="font-normal text-slate-400">({{ (int) round($priorityCount / $priorityTotal * 100) }}%)</span></span></div><div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="{{ $bar }} h-full rounded-full" style="width: {{ ($priorityCount / $priorityTotal) * 100 }}%"></div></div></div>
                @endforeach
            </div>
            <div class="mt-6 rounded-xl bg-slate-50 p-3"><p class="text-[10px] font-medium text-slate-500">Délai moyen de résolution</p><p class="mt-1 text-xl font-bold text-slate-900">{{ $averageResolutionDays }} <span class="text-xs font-medium text-slate-400">jours</span></p></div>
        </article>
    </section>

    <section class="grid gap-5 lg:grid-cols-2">
        <article class="card p-5 md:p-6">
            <div class="flex items-start justify-between"><div><h2 class="text-sm font-bold text-slate-900">Répartition par catégorie</h2><p class="mt-1 text-xs text-slate-500">Tickets créés sur la période</p></div><span class="rounded-xl bg-violet-50 p-2 text-violet-700"><x-icon name="layers"/></span></div>
            <div class="mt-5 space-y-4">
                @forelse($categories as $item)
                    <div class="flex items-center gap-3"><span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $item->category->color }}"></span><span class="min-w-0 flex-1 truncate text-[11px] font-medium text-slate-600">{{ $item->category->name }}</span><div class="h-1.5 w-20 overflow-hidden rounded-full bg-slate-100 sm:w-32"><div class="h-full rounded-full" style="width: {{ ($item->total / $maxCategoryCount) * 100 }}%;background-color: {{ $item->category->color }}"></div></div><span class="w-6 text-right text-[10px] font-semibold text-slate-700">{{ $item->total }}</span></div>
                @empty<p class="py-5 text-center text-xs text-slate-500">Aucune demande sur cette période.</p>@endforelse
            </div>
        </article>
        <article class="card p-5 md:p-6">
            <div class="flex items-start justify-between"><div><h2 class="text-sm font-bold text-slate-900">Charge des agents</h2><p class="mt-1 text-xs text-slate-500">Demandes actives assignées pendant la période</p></div><span class="rounded-xl bg-sky-50 p-2 text-sky-700"><x-icon name="users"/></span></div>
            <div class="mt-5 space-y-4">
                @forelse($agents as $agent)
                    <div class="flex items-center gap-3"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-[10px] font-bold text-slate-700">{{ strtoupper(substr($agent->name, 0, 1)) }}</span><div class="min-w-0 flex-1"><div class="mb-1.5 flex justify-between gap-2"><span class="truncate text-[11px] font-semibold text-slate-700">{{ $agent->name }}</span><span class="text-[10px] font-bold text-slate-600">{{ $agent->active_tickets_count }}</span></div><div class="h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-teal-500" style="width: {{ ($agent->active_tickets_count / $maxAgentLoad) * 100 }}%"></div></div></div></div>
                @empty<p class="py-5 text-center text-xs text-slate-500">Aucun agent actif.</p>@endforelse
            </div>
        </article>
    </section>

    <article class="card p-5 md:p-6">
        <div class="mb-4 flex items-start justify-between"><div><h2 class="text-sm font-bold text-slate-900">Statuts</h2><p class="mt-1 text-xs text-slate-500">État actuel des demandes de la période</p></div><span class="text-[10px] font-medium text-slate-400">{{ $total }} tickets</span></div>
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
            @foreach($statusLabels as $key => $label)
                @php($statusCount = (int) ($statuses[$key] ?? 0))
                <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3"><p class="text-[10px] font-medium text-slate-500">{{ $label }}</p><div class="mt-1 flex items-end justify-between"><span class="text-xl font-bold text-slate-800">{{ $statusCount }}</span><span class="text-[9px] text-slate-400">{{ $total ? (int) round($statusCount / $total * 100) : 0 }}%</span></div></div>
            @endforeach
        </div>
    </article>
</div>
@endsection
