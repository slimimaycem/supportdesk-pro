@extends('layouts.app')
@section('title', $ticket->reference)
@section('breadcrumb', 'Ticket '.$ticket->reference)
@section('content')
<div class="animate-rise-in space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
        <div><a href="{{ route('tickets.index') }}" class="mb-3 inline-flex items-center gap-2 text-xs font-semibold text-slate-500 transition hover:text-teal-700">← Retour aux tickets</a><p class="page-kicker mb-1">{{ $ticket->reference }} · {{ $ticket->category->name }}</p><h1 class="page-title max-w-3xl">{{ $ticket->title }}</h1><div class="mt-3 flex flex-wrap items-center gap-2.5">@include('tickets.partials.status', ['status' => $ticket->status]) @include('tickets.partials.priority', ['priority' => $ticket->priority]) @if($ticket->isOverdue())<span class="status-badge bg-rose-50 text-rose-700">En retard</span>@endif</div></div>
        <div class="text-xs text-slate-500">Créé le {{ $ticket->created_at->format('d/m/Y à H:i') }}</div>
    </div>
    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
        <div class="space-y-6">
            <section class="card p-5 md:p-6"><div class="mb-4 flex items-center justify-between"><h2 class="text-sm font-bold text-slate-900">Description de la demande</h2><span class="text-[10px] text-slate-400">Par {{ $ticket->requester->name }}</span></div><p class="whitespace-pre-line text-sm leading-7 text-slate-600">{{ $ticket->description }}</p></section>
            <section class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4"><div><h2 class="text-sm font-bold text-slate-900">Conversation <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[10px] text-slate-500">{{ $ticket->comments->count() }}</span></h2><p class="mt-1 text-xs text-slate-500">Échangez des informations concernant cette demande.</p></div><span class="rounded-xl bg-teal-50 p-2 text-teal-700"><x-icon name="message" class="h-4 w-4"/></span></div>
                <div class="space-y-4 p-5">
                    @forelse($ticket->comments as $comment)
                        <div class="flex gap-3 rounded-xl {{ $comment->is_internal ? 'border border-amber-200/80 bg-amber-50/70 p-3' : 'border border-slate-100 bg-slate-50/70 p-3' }}">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $comment->is_internal ? 'bg-amber-100 text-amber-800' : 'bg-teal-50 text-teal-800' }} text-xs font-bold">{{ strtoupper(substr($comment->user->name, 0, 1)) }}</div>
                            <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-2"><span class="text-xs font-semibold text-slate-800">{{ $comment->user->name }}</span>@if($comment->is_internal)<span class="rounded-full bg-amber-100 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide text-amber-800">Note interne</span>@endif<span class="text-[10px] text-slate-400">{{ $comment->created_at->diffForHumans() }}</span></div><p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $comment->body }}</p></div>
                        </div>
                    @empty
                        <p class="py-5 text-center text-sm text-slate-500">Aucun message dans cette conversation.</p>
                    @endforelse
                </div>
                @can('comment', $ticket)
                    <form method="POST" action="{{ route('tickets.comments.store', $ticket) }}" class="border-t border-slate-100 bg-slate-50/70 p-5">
                        @csrf
                        <label for="body" class="form-label">Votre message</label><textarea id="body" name="body" rows="3" required maxlength="5000" class="form-input" placeholder="Écrivez votre réponse…">{{ old('body') }}</textarea>
                        @can('internalNote', $ticket)<label class="mt-3 inline-flex items-center gap-2 text-xs font-medium text-amber-800"><input type="checkbox" name="is_internal" value="1" class="rounded border-amber-300 text-amber-700 focus:ring-amber-500"> Ajouter comme note interne (visible uniquement par l’équipe)</label>@endcan
                        <div class="mt-3 flex justify-end"><button class="btn-primary"><x-icon name="arrow" class="h-4 w-4"/>Envoyer</button></div>
                    </form>
                @endcan
            </section>
        </div>
        <aside class="space-y-5">
            <section class="card p-5">
                <h2 class="text-sm font-bold text-slate-900">Détails du ticket</h2>
                <dl class="mt-4 space-y-4 text-xs"><div><dt class="text-slate-400">Demandeur</dt><dd class="mt-1 font-semibold text-slate-700">{{ $ticket->requester->name }}</dd></div><div><dt class="text-slate-400">Agent assigné</dt><dd class="mt-1 font-semibold text-slate-700">{{ $ticket->assignedAgent?->name ?? 'En attente d’assignation' }}</dd></div><div><dt class="text-slate-400">Échéance</dt><dd class="mt-1 font-semibold {{ $ticket->isOverdue() ? 'text-rose-600' : 'text-slate-700' }}">{{ $ticket->due_at?->format('d/m/Y H:i') ?? 'Non définie' }}</dd></div><div><dt class="text-slate-400">Dernière mise à jour</dt><dd class="mt-1 font-semibold text-slate-700">{{ $ticket->updated_at->diffForHumans() }}</dd></div></dl>
                @can('update', $ticket)
                    <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="mt-5 space-y-4 border-t border-slate-100 pt-5">
                        @csrf @method('PATCH')
                        <div><label class="form-label" for="status">Statut</label><select id="status" name="status" class="form-select">@foreach(\App\Models\Ticket::STATUSES as $key => $label)<option value="{{ $key }}" @selected($ticket->status === $key)>{{ $label }}</option>@endforeach</select></div>
                        <div><label class="form-label" for="priority">Priorité</label><select id="priority" name="priority" class="form-select">@foreach(\App\Models\Ticket::PRIORITIES as $key => $label)<option value="{{ $key }}" @selected($ticket->priority === $key)>{{ $label }}</option>@endforeach</select></div>
                        @if(auth()->user()->hasRole('admin'))<div><label class="form-label" for="assigned_agent_id">Assigner à</label><select id="assigned_agent_id" name="assigned_agent_id" class="form-select"><option value="">Non assigné</option>@foreach($agents as $agent)<option value="{{ $agent->id }}" @selected($ticket->assigned_agent_id === $agent->id)>{{ $agent->name }}</option>@endforeach</select></div>@endif
                        <button class="btn-primary w-full justify-center">Enregistrer les changements</button>
                    </form>
                @endcan
            </section>
            <section class="card p-5"><h2 class="text-sm font-bold text-slate-900">Historique</h2><div class="mt-4 space-y-4">
                @forelse($ticket->statusLogs->take(8) as $log)
                    <div class="relative flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-teal-500 ring-4 ring-teal-50"></span><div><p class="text-xs font-medium text-slate-700">{{ $log->new_value ?? $log->event }}@if($log->field === 'status' && $log->new_value)<span class="text-slate-500"> · {{ \App\Models\Ticket::STATUSES[$log->new_value] ?? $log->new_value }}</span>@endif</p><p class="mt-1 text-[10px] text-slate-400">{{ $log->user?->name ?? 'Système' }} · {{ $log->created_at->diffForHumans() }}</p></div></div>
                @empty<p class="text-xs text-slate-500">Aucun changement enregistré.</p>@endforelse
            </div></section>
            @can('delete', $ticket)<form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Supprimer définitivement ce ticket ?')">@csrf @method('DELETE')<button class="btn-danger">Supprimer le ticket</button></form>@endcan
        </aside>
    </div>
</div>
@endsection
