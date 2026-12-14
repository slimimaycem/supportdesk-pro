@extends('layouts.app')
@section('title', 'Centre d’aide')
@section('breadcrumb', 'Centre d’aide')
@section('content')
<div class="kb-page animate-rise-in space-y-8">
    <section class="kb-hero">
        <div class="kb-hero-layout">
            <div class="kb-hero-copy">
                <span class="kb-hero-label"><x-icon name="spark" class="h-3.5 w-3.5"/>Base de connaissances SupportDesk Pro</span>
                <h1>Des réponses claires,<br class="hidden sm:block"> au bon moment.</h1>
                <p>Explorez nos guides et conseils pour résoudre rapidement les problèmes courants et tirer le meilleur parti de votre espace de travail.</p>
                <div class="kb-hero-actions">
                    <a href="#guides" class="kb-hero-primary">Explorer les guides <x-icon name="arrow" class="h-4 w-4"/></a>
                    @can('create', \App\Models\Ticket::class)
                        <a href="{{ route('tickets.create') }}" class="kb-hero-secondary"><x-icon name="plus" class="h-4 w-4"/>Créer une demande</a>
                    @endcan
                </div>
                <div class="kb-hero-footnote">
                    <x-icon name="book" class="h-4 w-4"/>
                    {{ $articles->total() }} ressource{{ $articles->total() === 1 ? '' : 's' }} à parcourir
                </div>
            </div>

            <div class="kb-hero-visual" aria-hidden="true">
                <div class="kb-hero-orbit kb-hero-orbit-one"></div>
                <div class="kb-hero-orbit kb-hero-orbit-two"></div>
                <div class="kb-hero-document">
                    <span class="kb-hero-document-icon"><x-icon name="book" class="h-7 w-7"/></span>
                    <span class="kb-document-line kb-document-line-long"></span>
                    <span class="kb-document-line"></span>
                    <span class="kb-document-line kb-document-line-short"></span>
                    <span class="kb-document-highlight"></span>
                </div>
                <span class="kb-hero-note kb-hero-note-top"><x-icon name="spark" class="h-3.5 w-3.5"/>Guides pratiques</span>
                <span class="kb-hero-note kb-hero-note-bottom"><x-icon name="check" class="h-3.5 w-3.5"/>Une aide, à votre rythme</span>
            </div>
        </div>
    </section>

    <section id="guides" class="kb-guides-section">
        <div class="kb-section-heading">
            <div>
                <span class="kb-section-kicker">LE CENTRE DE RESSOURCES</span>
                <h2>Guides et réponses</h2>
                <p>Des conseils concrets pour les situations les plus fréquentes.</p>
            </div>
            <span class="kb-article-count"><strong>{{ $articles->total() }}</strong> article{{ $articles->total() === 1 ? '' : 's' }}</span>
        </div>

        <div class="kb-article-grid">
            @forelse($articles as $article)
            <a href="{{ route('articles.show', $article) }}" class="kb-article-card group">
                <div class="kb-article-card-top">
                    <span class="kb-article-card-icon"><x-icon name="book" class="h-5 w-5"/></span>
                    <span class="kb-article-card-arrow"><x-icon name="arrow" class="h-4 w-4"/></span>
                </div>
                <span class="kb-article-card-kicker">GUIDE PRATIQUE</span>
                <h3>{{ $article->title }}</h3>
                <p class="kb-article-excerpt">{{ $article->excerpt ?: 'Consultez ce guide pour découvrir les étapes et conseils utiles.' }}</p>
                <div class="kb-article-card-footer">
                    <span class="kb-author">
                        <span class="kb-author-avatar"><x-icon name="user" class="h-3.5 w-3.5"/></span>
                        <span class="truncate">{{ $article->author->name }}</span>
                    </span>
                    <span class="kb-read-link">Lire le guide <x-icon name="arrow" class="h-3.5 w-3.5"/></span>
                </div>
            </a>
            @empty
            <div class="kb-empty-state">
                <span class="kb-empty-icon"><x-icon name="book" class="h-6 w-6"/></span>
                <h3>Les guides arrivent bientôt</h3>
                <p>Aucun article n’est publié pour le moment. Vous pouvez tout de même contacter notre équipe pour obtenir de l’aide.</p>
                @can('create', \App\Models\Ticket::class)
                    <a href="{{ route('tickets.create') }}" class="btn-primary mt-5 h-11 justify-center px-4 text-xs"><x-icon name="plus" class="h-4 w-4"/>Créer une demande</a>
                @endcan
            </div>
            @endforelse
        </div>
    </section>

    @if($articles->hasPages())
        <div class="kb-pagination">{{ $articles->links() }}</div>
    @endif

    @can('create', \App\Models\Ticket::class)
        <section class="kb-help-cta">
            <span class="kb-help-cta-icon"><x-icon name="lifebuoy" class="h-5 w-5"/></span>
            <div class="min-w-0 flex-1">
                <h2>Vous n’avez pas trouvé la réponse ?</h2>
                <p>Décrivez votre situation et notre équipe vous accompagnera.</p>
            </div>
            <a href="{{ route('tickets.create') }}" class="btn-primary h-11 shrink-0 justify-center px-4 text-xs">Créer une demande <x-icon name="arrow" class="h-4 w-4"/></a>
        </section>
    @endcan
</div>
@endsection
