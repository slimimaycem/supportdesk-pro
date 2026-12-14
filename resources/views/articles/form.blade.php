@extends('layouts.app')
@section('title', $article->exists ? 'Modifier un article' : 'Nouvel article')
@section('breadcrumb', 'Gestion de la FAQ')
@section('content')
<div class="kb-editor-page animate-rise-in">
    <a href="{{ route('articles.manage') }}" class="kb-back-link">
        <x-icon name="arrow" class="h-4 w-4 rotate-180"/>
        Retour à la gestion de la FAQ
    </a>

    <header class="kb-editor-header">
        <span class="kb-admin-kicker"><x-icon name="book" class="h-3.5 w-3.5"/>BASE DE CONNAISSANCES</span>
        <h1 class="page-title">{{ $article->exists ? 'Modifier l’article' : 'Créer un article' }}</h1>
        <p class="page-description">Partagez des réponses claires et utiles avec les clients et l’équipe.</p>
    </header>

    <div class="kb-editor-layout">
        <form method="POST" action="{{ $article->exists ? route('articles.update', $article) : route('articles.store') }}" class="card kb-editor-form">
            @csrf
            @if($article->exists)
                @method('PATCH')
            @endif

            <div class="kb-editor-form-heading">
                <span class="kb-manage-icon"><x-icon name="settings" class="h-4 w-4"/></span>
                <div>
                    <h2>Contenu de l’article</h2>
                    <p>Les champs marqués d’un astérisque sont obligatoires.</p>
                </div>
            </div>

            <div class="kb-form-field">
                <label class="kb-field-label" for="title">
                    <span>Titre <span class="text-teal-700">*</span></span>
                    <span>180 caractères maximum</span>
                </label>
                <input id="title" name="title" required maxlength="180" value="{{ old('title', $article->title) }}" aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}" class="form-input h-12 {{ $errors->has('title') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-50' : '' }}" placeholder="Ex. Se connecter au réseau du bureau">
                @error('title')
                    <p class="kb-field-error">{{ $message }}</p>
                @else
                    <p class="kb-field-hint">Choisissez un titre simple, précis et facile à retrouver.</p>
                @enderror
            </div>

            <div class="kb-form-field">
                <label class="kb-field-label" for="excerpt">
                    <span>Résumé</span>
                    <span>Facultatif · 300 caractères maximum</span>
                </label>
                <textarea id="excerpt" name="excerpt" rows="3" maxlength="300" aria-invalid="{{ $errors->has('excerpt') ? 'true' : 'false' }}" class="form-input kb-form-textarea {{ $errors->has('excerpt') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-50' : '' }}" placeholder="Présentez en quelques mots la réponse apportée par cet article.">{{ old('excerpt', $article->excerpt) }}</textarea>
                @error('excerpt')
                    <p class="kb-field-error">{{ $message }}</p>
                @else
                    <p class="kb-field-hint">Ce texte sera affiché dans la liste des guides.</p>
                @enderror
            </div>

            <div class="kb-form-field">
                <label class="kb-field-label" for="body">
                    <span>Contenu <span class="text-teal-700">*</span></span>
                    <span>30 000 caractères maximum</span>
                </label>
                <textarea id="body" name="body" rows="14" required maxlength="30000" aria-invalid="{{ $errors->has('body') ? 'true' : 'false' }}" class="form-input kb-form-textarea kb-form-body {{ $errors->has('body') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-50' : '' }}" placeholder="Décrivez les étapes à suivre, les vérifications utiles et les solutions possibles.">{{ old('body', $article->body) }}</textarea>
                @error('body')
                    <p class="kb-field-error">{{ $message }}</p>
                @else
                    <p class="kb-field-hint">Le texte brut et les retours à la ligne seront conservés dans le guide publié.</p>
                @enderror
            </div>

            <div class="kb-form-field">
                <label class="kb-field-label" for="status">
                    <span>Publication</span>
                    <span>Choisissez la visibilité de l’article</span>
                </label>
                <select id="status" name="status" required aria-invalid="{{ $errors->has('status') ? 'true' : 'false' }}" class="form-select h-12 {{ $errors->has('status') ? 'border-rose-300 focus:border-rose-400 focus:ring-rose-50' : '' }}">
                    <option value="draft" @selected(old('status', $article->status ?: 'draft') === 'draft')>Brouillon — non visible au public</option>
                    <option value="published" @selected(old('status', $article->status) === 'published')>Publié — visible dans le centre d’aide</option>
                </select>
                @error('status')
                    <p class="kb-field-error">{{ $message }}</p>
                @else
                    <p class="kb-field-hint">Vous pourrez modifier ce choix ultérieurement.</p>
                @enderror
            </div>

            <div class="kb-editor-actions">
                <a href="{{ route('articles.manage') }}" class="btn-secondary h-11 justify-center px-5 text-xs">Annuler</a>
                <button type="submit" class="btn-primary h-11 justify-center px-5 text-xs">
                    <x-icon name="check" class="h-4 w-4"/>
                    {{ $article->exists ? 'Enregistrer les modifications' : 'Enregistrer l’article' }}
                </button>
            </div>
        </form>

        <aside class="kb-editor-aside">
            <section class="kb-editor-help-card">
                <span class="kb-aside-icon"><x-icon name="spark" class="h-5 w-5"/></span>
                <span class="kb-aside-kicker">CONSEILS DE RÉDACTION</span>
                <h2>Un guide utile, étape par étape.</h2>
                <ul>
                    <li><span><x-icon name="check" class="h-3 w-3"/></span>Un titre descriptif et facile à repérer.</li>
                    <li><span><x-icon name="check" class="h-3 w-3"/></span>Des consignes courtes et ordonnées.</li>
                    <li><span><x-icon name="check" class="h-3 w-3"/></span>Un résumé qui annonce clairement la solution.</li>
                </ul>
            </section>
            <section class="kb-editor-visibility-card">
                <span class="kb-visibility-icon"><x-icon name="shield" class="h-4 w-4"/></span>
                <div>
                    <h2>Publication sécurisée</h2>
                    <p>Seuls les articles publiés apparaissent dans le centre d’aide. Le contenu est affiché comme texte, sans exécuter de code HTML.</p>
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection
