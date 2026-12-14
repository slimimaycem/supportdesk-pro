@extends('layouts.app')
@section('title', 'Gestion de la FAQ')
@section('breadcrumb', 'Gestion de la FAQ')
@section('content')
<div class="kb-admin-page animate-rise-in space-y-6">
    <header class="kb-admin-header">
        <div class="min-w-0">
            <span class="kb-admin-kicker"><x-icon name="settings" class="h-3.5 w-3.5"/>ESPACE ÉDITORIAL</span>
            <h1 class="page-title">Gestion de la FAQ</h1>
            <p class="page-description">Rédigez, publiez et maintenez les guides destinés aux clients et à l’équipe.</p>
        </div>
        <div class="kb-admin-actions">
            <a href="{{ route('articles.index') }}" class="btn-secondary h-11 justify-center px-4 text-xs">
                <x-icon name="book" class="h-4 w-4"/>
                Voir le centre d’aide
            </a>
            <a href="{{ route('articles.create') }}" class="btn-primary h-11 justify-center px-4 text-xs">
                <x-icon name="plus" class="h-4 w-4"/>
                Nouvel article
            </a>
        </div>
    </header>

    <section class="card kb-manage-panel">
        <div class="kb-manage-heading">
            <div class="kb-manage-title">
                <span class="kb-manage-icon"><x-icon name="book" class="h-4 w-4"/></span>
                <div>
                    <h2>Articles de la base de connaissances</h2>
                    <p>Consultez et mettez à jour les ressources de SupportDesk Pro.</p>
                </div>
            </div>
            <span class="kb-manage-count"><strong>{{ $articles->total() }}</strong> article{{ $articles->total() === 1 ? '' : 's' }}</span>
        </div>

        @if($articles->isEmpty())
            <div class="kb-empty-state kb-admin-empty">
                <span class="kb-empty-icon"><x-icon name="book" class="h-6 w-6"/></span>
                <h3>Aucun article pour le moment</h3>
                <p>Créez un premier guide pour aider les clients à trouver rapidement leurs réponses.</p>
                <a href="{{ route('articles.create') }}" class="btn-primary mt-5 h-11 justify-center px-4 text-xs"><x-icon name="plus" class="h-4 w-4"/>Créer un article</a>
            </div>
        @else
            <div class="kb-manage-cards xl:hidden">
                @foreach($articles as $article)
                    <article class="kb-manage-card">
                        <div class="kb-manage-card-top">
                            <span class="kb-manage-card-icon"><x-icon name="book" class="h-4 w-4"/></span>
                            <span class="kb-status-pill {{ $article->status === 'published' ? 'kb-status-published' : 'kb-status-draft' }}">
                                <span></span>{{ $article->status === 'published' ? 'Publié' : 'Brouillon' }}
                            </span>
                        </div>
                        <a href="{{ route('articles.show', $article) }}" class="kb-manage-card-title">{{ $article->title }}</a>
                        <p class="kb-manage-card-excerpt">{{ $article->excerpt ?: 'Aucun résumé ajouté.' }}</p>
                        <div class="kb-manage-card-meta">
                            <span>Par {{ $article->author->name }}</span>
                            <span>{{ $article->updated_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="kb-manage-card-actions">
                            <a href="{{ route('articles.edit', $article) }}" class="btn-secondary h-10 flex-1 justify-center px-3 text-xs">Modifier</a>
                            <form method="POST" action="{{ route('articles.destroy', $article) }}" onsubmit="return confirm('Supprimer cet article ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger h-10 justify-center px-3">Supprimer</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="kb-manage-table-wrap hidden xl:block">
                <table class="kb-manage-table w-full min-w-[820px]">
                    <thead>
                        <tr class="table-head">
                            <th class="px-6 py-3.5">Article</th>
                            <th class="px-4 py-3.5">Auteur</th>
                            <th class="px-4 py-3.5">Statut</th>
                            <th class="px-4 py-3.5">Mis à jour</th>
                            <th class="px-6 py-3.5"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($articles as $article)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="kb-table-article">
                                        <span class="kb-table-article-icon"><x-icon name="book" class="h-4 w-4"/></span>
                                        <span class="min-w-0">
                                            <a href="{{ route('articles.show', $article) }}" class="kb-manage-card-title">{{ $article->title }}</a>
                                            <span class="mt-1 block max-w-xl truncate text-[10px] text-slate-400">{{ $article->excerpt ?: 'Aucun résumé ajouté.' }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-xs font-medium text-slate-600">{{ $article->author->name }}</td>
                                <td class="px-4 py-4">
                                    <span class="kb-status-pill {{ $article->status === 'published' ? 'kb-status-published' : 'kb-status-draft' }}">
                                        <span></span>{{ $article->status === 'published' ? 'Publié' : 'Brouillon' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-[10px] text-slate-500">{{ $article->updated_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('articles.edit', $article) }}" class="btn-secondary h-9 px-3 text-[11px]">Modifier</a>
                                        <form method="POST" action="{{ route('articles.destroy', $article) }}" onsubmit="return confirm('Supprimer cet article ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger h-9 px-3 text-[11px]">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if($articles->hasPages())
            <div class="kb-pagination kb-manage-pagination">{{ $articles->links() }}</div>
        @endif
    </section>
</div>
@endsection
