@extends('layouts.app')
@section('title', $article->title)
@section('breadcrumb', 'Centre d’aide')
@section('content')
<div class="kb-detail-page animate-rise-in">
    <div class="kb-detail-toolbar">
        <a href="{{ route('articles.index') }}" class="kb-back-link">
            <x-icon name="arrow" class="h-4 w-4 rotate-180"/>
            Centre d’aide
        </a>
        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('articles.edit', $article) }}" class="btn-secondary h-10 justify-center px-3 text-xs">
                <x-icon name="settings" class="h-3.5 w-3.5"/>
                Modifier l’article
            </a>
        @endif
    </div>

    <div class="kb-detail-layout">
        <article class="kb-article-main">
            <header class="kb-article-cover">
                <div class="kb-article-cover-mark"><x-icon name="book" class="h-6 w-6"/></div>
                <div class="kb-article-cover-labels">
                    <span class="kb-article-label">GUIDE PRATIQUE</span>
                    @if($article->status === 'draft')
                        <span class="kb-draft-label">BROUILLON</span>
                    @endif
                </div>
                <h1>{{ $article->title }}</h1>
                @if($article->excerpt)
                    <p class="kb-article-lead">{{ $article->excerpt }}</p>
                @endif
                <div class="kb-article-byline">
                    <span class="kb-author-avatar kb-author-avatar-large"><x-icon name="user" class="h-4 w-4"/></span>
                    <span>Par <strong>{{ $article->author->name }}</strong></span>
                    <span class="kb-byline-separator"></span>
                    <span>{{ $article->published_at?->translatedFormat('d F Y') ?? 'Non publié' }}</span>
                </div>
            </header>

            <div class="kb-article-paper">
                <div class="kb-article-body">{{ $article->body }}</div>
            </div>
        </article>

        <aside class="kb-detail-aside">
            <section class="kb-aside-card kb-aside-support">
                <span class="kb-aside-icon"><x-icon name="lifebuoy" class="h-5 w-5"/></span>
                <span class="kb-aside-kicker">BESOIN D’AIDE ?</span>
                <h2>On est là pour vous.</h2>
                <p>Si ce guide ne répond pas à votre question, notre équipe peut vous accompagner.</p>
                @can('create', \App\Models\Ticket::class)
                    <a href="{{ route('tickets.create') }}" class="kb-aside-action">Créer une demande <x-icon name="arrow" class="h-4 w-4"/></a>
                @endcan
            </section>

            <a href="{{ route('articles.index') }}" class="kb-aside-back">
                <span class="kb-aside-back-icon"><x-icon name="book" class="h-4 w-4"/></span>
                <span class="min-w-0 flex-1">
                    <strong>Explorer les ressources</strong>
                    <small>Retour au centre d’aide</small>
                </span>
                <x-icon name="arrow" class="h-4 w-4 shrink-0"/>
            </a>
        </aside>
    </div>
</div>
@endsection
