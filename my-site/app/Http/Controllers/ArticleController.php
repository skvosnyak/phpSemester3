<?php

namespace App\Http\Controllers;

use App\Mail\NewArticleMail;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;

class ArticleController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Article::class);

        $articles = Article::latest()->paginate(6);

        return view('pages.articles.index', compact('articles'));
    }

    public function create()
    {
        Gate::authorize('create', Article::class);

        return view('pages.articles.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $article = Article::create($validated);

        $moderators = User::whereHas('role', fn ($query) => $query->where('name', Role::MODERATOR))->get();

        if ($moderators->isNotEmpty()) {
            Mail::to($moderators)->send(new NewArticleMail($article));
        }

        return redirect()
            ->route('articles.index');
    }

    public function show(Article $article)
    {
        Gate::authorize('view', $article);

        $article->load(['comments' => fn ($query) => $query->where('is_approved', true)->with('user')]);

        return view('pages.articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        Gate::authorize('update', $article);

        return view('pages.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $article->update($validated);

        return redirect()
            ->route('articles.index');
    }

    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        return redirect()
            ->route('articles.index');
    }
}
