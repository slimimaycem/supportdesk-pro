@extends('layouts.app')
@section('title', 'Catégories')
@section('breadcrumb', 'Catégories')
@section('content')
<div class="animate-rise-in space-y-6">
    <div><p class="page-kicker">Administration</p><h1 class="page-title">Catégories</h1><p class="page-description">Organisez les demandes pour faciliter leur prise en charge.</p></div>
    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.3fr)_360px]">
        <section class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4"><h2 class="text-sm font-bold text-slate-900">Catégories actives et archivées</h2></div>
            <div class="divide-y divide-slate-100">
                @forelse($categories as $category)
                    <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center">
                        <span class="h-3 w-3 shrink-0 rounded-full" style="background-color: {{ $category->color }}"></span>
                        <div class="min-w-0 flex-1"><div class="flex items-center gap-2"><p class="text-sm font-semibold text-slate-800">{{ $category->name }}</p>@if(!$category->is_active)<span class="rounded-full bg-slate-100 px-2 py-0.5 text-[9px] font-semibold text-slate-500">Archivée</span>@endif</div><p class="mt-1 text-xs text-slate-500">{{ $category->description ?: 'Aucune description' }} · {{ $category->tickets_count }} ticket{{ $category->tickets_count === 1 ? '' : 's' }}</p></div>
                        <form method="POST" action="{{ route('categories.update', $category) }}" class="flex flex-wrap items-center gap-2">@csrf @method('PATCH')<input type="hidden" name="name" value="{{ $category->name }}"><input type="hidden" name="description" value="{{ $category->description }}"><input type="hidden" name="color" value="{{ $category->color }}"><input type="hidden" name="is_active" value="{{ $category->is_active ? 0 : 1 }}"><button class="btn-secondary px-3 py-2 text-[11px]">{{ $category->is_active ? 'Archiver' : 'Réactiver' }}</button></form>
                        @if($category->tickets_count === 0)<form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Supprimer cette catégorie ?')">@csrf @method('DELETE')<button class="btn-danger">Supprimer</button></form>@endif
                    </div>
                @empty<p class="p-8 text-sm text-slate-500">Aucune catégorie n’a été créée.</p>@endforelse
            </div>
        </section>
        <form method="POST" action="{{ route('categories.store') }}" class="card h-fit space-y-5 p-5">
            @csrf<h2 class="text-sm font-bold text-slate-900">Ajouter une catégorie</h2>
            <div><label class="form-label" for="name">Nom</label><input id="name" name="name" required maxlength="80" class="form-input" placeholder="Ex. Matériel"></div>
            <div><label class="form-label" for="description">Description</label><input id="description" name="description" maxlength="180" class="form-input" placeholder="Décrivez brièvement cette catégorie"></div>
            <div><label class="form-label" for="color">Couleur</label><div class="flex items-center gap-3"><input id="color" type="color" name="color" value="#0f766e" class="h-10 w-14 rounded-lg border border-slate-200 bg-white p-1"><span class="text-xs text-slate-500">Identifie visuellement la catégorie.</span></div></div>
            <button class="btn-primary w-full justify-center"><x-icon name="plus" class="h-4 w-4"/>Créer la catégorie</button>
        </form>
    </div>
</div>
@endsection
