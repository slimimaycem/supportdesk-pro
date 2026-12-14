@extends('layouts.app')
@section('title', 'Nouvelle demande')
@section('breadcrumb', 'Nouvelle demande')
@section('content')
@php
    $priorityDescriptions = [
        'low' => 'Impact limité',
        'medium' => 'Activité ralentie',
        'urgent' => 'À traiter en priorité',
    ];
    $priorityIcons = [
        'low' => ['grid', 'bg-sky-50 text-sky-700'],
        'medium' => ['clock', 'bg-amber-50 text-amber-700'],
        'urgent' => ['alert', 'bg-rose-50 text-rose-700'],
    ];
@endphp
<div class="mx-auto max-w-6xl animate-rise-in">
    <a href="{{ route('tickets.index') }}" class="mb-5 inline-flex items-center gap-2 rounded-lg py-1 text-xs font-semibold text-slate-500 transition hover:text-teal-800"><x-icon name="arrow" class="h-3.5 w-3.5 rotate-180"/>Retour aux tickets</a>

    <div class="mb-6">
        <p class="page-kicker">Nouvelle demande</p>
        <h1 class="page-title">Comment pouvons-nous vous aider&nbsp;?</h1>
        <p class="page-description">Décrivez votre problème : notre équipe pourra le prendre en charge plus rapidement.</p>
    </div>

    <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_290px] xl:gap-6">
        <form method="POST" action="{{ route('tickets.store') }}" class="ticket-form-card card min-w-0 overflow-hidden">
            @csrf
            <div class="ticket-form-header border-b border-slate-100 px-5 py-5 sm:px-7">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700"><x-icon name="ticket" class="h-5 w-5"/></span>
                    <div class="min-w-0">
                        <h2 class="text-sm font-bold text-slate-900">Détails de votre demande</h2>
                        <p class="mt-1 text-xs leading-5 text-slate-500">Les champs marqués d’un astérisque sont obligatoires.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-7 p-5 sm:p-7">
                <div>
                    <label for="title" class="form-label">Sujet <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <x-icon name="message" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"/>
                        <input id="title" name="title" minlength="20" maxlength="160" value="{{ old('title') }}" required aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}" aria-describedby="title-help" class="form-input h-12 pl-10 {{ $errors->has('title') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-50' : '' }}" placeholder="Ex. Impossible de me connecter au VPN">
                    </div>
                    <p id="title-help" class="mt-2 text-[11px] leading-5 text-slate-400">Résumez le problème en 20 caractères minimum. Vous pourrez détailler ensuite.</p>
                    @error('title')<p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                        <label for="description" class="form-label mb-0">Description détaillée <span class="text-rose-500">*</span></label>
                        <span class="text-[10px] font-medium text-slate-400">Soyez aussi précis que possible</span>
                    </div>
                    <textarea id="description" name="description" rows="7" required maxlength="10000" aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}" aria-describedby="description-help" class="form-input min-h-44 resize-y px-4 py-3.5 leading-6 {{ $errors->has('description') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-50' : '' }}" placeholder="Que se passe-t-il ? Quand le problème a-t-il commencé ? Voyez-vous un message d’erreur ?">{{ old('description') }}</textarea>
                    <p id="description-help" class="mt-2 flex items-start gap-1.5 text-[11px] leading-5 text-slate-400"><x-icon name="shield" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400"/>N’incluez jamais de mot de passe ni d’information confidentielle.</p>
                    @error('description')<p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-7 border-t border-slate-100 pt-6 xl:grid-cols-[minmax(200px,.8fr)_minmax(0,1.4fr)]">
                    <div>
                        <label for="category_id" class="form-label">Catégorie <span class="text-rose-500">*</span></label>
                        <div class="ticket-category-control relative">
                            <x-icon name="layers" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"/>
                            <select id="category_id" name="category_id" required aria-invalid="{{ $errors->has('category_id') ? 'true' : 'false' }}" class="ticket-category-select form-select h-12 pl-10 {{ $errors->has('category_id') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-50' : '' }}">
                                <option value="">Choisir une catégorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-icon name="chevron" class="ticket-category-icon pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"/>
                        </div>
                        <p class="mt-2 text-[11px] leading-5 text-slate-400">Choisissez le sujet qui correspond le mieux.</p>
                        @error('category_id')<p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <fieldset class="min-w-0">
                        <legend class="form-label">Priorité <span class="text-rose-500">*</span></legend>
                        <p class="-mt-1 mb-3 text-[11px] leading-5 text-slate-400">Sélectionnez le niveau d’impact sur votre activité.</p>
                        <div class="grid gap-2 sm:grid-cols-3">
                            @foreach(\App\Models\Ticket::PRIORITIES as $key => $label)
                                @php($priorityIcon = $priorityIcons[$key][0])
                                @php($priorityIconStyle = $priorityIcons[$key][1])
                                <label class="ticket-priority-choice group cursor-pointer">
                                    <input class="sr-only" type="radio" name="priority" value="{{ $key }}" @checked(old('priority', 'medium') === $key) required>
                                    <span class="ticket-priority-card flex h-full items-center gap-3 p-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $priorityIconStyle }}"><x-icon name="{{ $priorityIcon }}" class="h-4 w-4"/></span>
                                        <span class="min-w-0 flex-1"><span class="block text-xs font-semibold text-slate-800">{{ $label }}</span><span class="mt-1 block text-[10px] leading-4 text-slate-500">{{ $priorityDescriptions[$key] }}</span></span>
                                        <span class="priority-radio-indicator"><x-icon name="check" class="priority-check h-3 w-3"/></span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('priority')<p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                    </fieldset>
                </div>
            </div>

            <div class="ticket-form-footer flex flex-col gap-4 border-t border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                <p class="flex items-start gap-2.5 text-[10px] leading-4 text-slate-500"><span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-white text-teal-700 shadow-sm"><x-icon name="shield" class="h-3.5 w-3.5"/></span><span><span class="block font-semibold text-slate-700">Vos informations restent protégées</span><span class="mt-0.5 block text-slate-400">Ne saisissez aucun mot de passe dans le formulaire.</span></span></p>
                <div class="flex flex-col-reverse gap-2 sm:flex-row">
                    <a href="{{ route('tickets.index') }}" class="btn-secondary h-11 justify-center px-5 text-xs">Annuler</a>
                    <button type="submit" class="ticket-submit-button btn-primary h-11 justify-center px-5 text-xs"><x-icon name="plus" class="h-4 w-4"/>Envoyer la demande</button>
                </div>
            </div>
        </form>

        <aside class="space-y-4 xl:sticky xl:top-24">
            <section class="ticket-guidance-card card p-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700"><x-icon name="lifebuoy" class="h-5 w-5"/></span>
                <h2 class="mt-4 text-sm font-bold text-slate-900">Pour mieux vous aider</h2>
                <p class="mt-1 text-xs leading-5 text-slate-500">Quelques détails permettent à l’équipe de mieux comprendre votre situation.</p>
                <ul class="mt-4 space-y-3">
                    @foreach(['Décrivez les étapes qui déclenchent le problème.', 'Précisez quand il a commencé.', 'Copiez le texte exact du message d’erreur.'] as $tip)
                        <li class="flex items-start gap-2.5 text-[11px] leading-5 text-slate-600"><span class="mt-1 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-teal-50 text-[9px] font-bold text-teal-700">{{ $loop->iteration }}</span>{{ $tip }}</li>
                    @endforeach
                </ul>
            </section>

            <section class="overflow-hidden rounded-2xl bg-[#0b1733] p-5 text-white shadow-lg shadow-slate-900/10">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-teal-200"><x-icon name="shield" class="h-[18px] w-[18px]"/></span>
                <h2 class="mt-4 text-sm font-semibold">Votre sécurité compte</h2>
                <p class="mt-2 text-[11px] leading-5 text-slate-300">Ne partagez pas de mots de passe ou de données sensibles dans votre demande.</p>
                <a href="{{ route('articles.index') }}" class="mt-4 inline-flex items-center gap-1.5 text-[11px] font-semibold text-teal-200 transition hover:text-white">Consulter le centre d’aide <x-icon name="arrow" class="h-3.5 w-3.5"/></a>
            </section>
        </aside>
    </div>
</div>
@endsection
