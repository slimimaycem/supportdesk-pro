<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::where('status', 'published')->with('author')->latest('published_at')->paginate(9);

        return view('articles.index', ['articles' => $articles]);
    }

    public function show(Article $article): View
    {
        abort_unless($article->status === 'published' || auth()->user()->hasRole('admin'), 404);

        return view('articles.show', ['article' => $article->load('author')]);
    }

    public function manage(): View
    {
        return view('articles.manage', ['articles' => Article::with('author')->latest()->paginate(12)]);
    }

    public function create(): View
    {
        return view('articles.form', ['article' => new Article]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['author_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        $article = Article::create($data);

        return redirect()->route('articles.manage')->with('success', 'L’article a été créé.');
    }

    public function edit(Article $article): View
    {
        return view('articles.form', ['article' => $article]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validated($request);
        if ($article->title !== $data['title']) {
            $data['slug'] = $this->uniqueSlug($data['title'], $article->id);
        }
        $data['published_at'] = $data['status'] === 'published' ? ($article->published_at ?? now()) : null;
        $article->update($data);

        return redirect()->route('articles.manage')->with('success', 'L’article a été mis à jour.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return back()->with('success', 'L’article a été supprimé.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string', 'max:30000'],
            'status' => ['required', 'in:draft,published'],
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;
        while (Article::where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
