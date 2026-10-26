<?php

namespace App\Http\Controllers;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    private const PER_PAGE = 6;

    // Время жизни кеша списка новостей, в секундах
    private const INDEX_CACHE_TTL = 600;

    public static function indexCacheKey(int $page): string
    {
        return "articles.index.page.{$page}";
    }

    public static function showCacheKey(int $articleId): string
    {
        return "articles.show.{$articleId}";
    }

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Article::class);

        $page = max(1, $request->integer('page', 1));

        $articles = Cache::remember(
            self::indexCacheKey($page),
            self::INDEX_CACHE_TTL,
            fn () => Article::latest()->paginate(self::PER_PAGE),
        );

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

        // Новая статья сдвигает все страницы списка — сбрасываем кеш каждой
        $lastPage = (int) ceil(Article::count() / self::PER_PAGE);
        for ($page = 1; $page <= $lastPage; $page++) {
            Cache::forget(self::indexCacheKey($page));
        }

        VeryLongJob::dispatch($article);
        NewArticleEvent::dispatch($article);

        // Уведомление в БД всем читателям, кроме текущего пользователя
        $readers = User::whereHas('role', fn ($query) => $query->where('name', Role::READER))
            ->whereKeyNot($request->user()->id)
            ->get();
        Notification::send($readers, new NewArticleNotification($article));

        return redirect()
            ->route('articles.index');
    }

    public function show(Article $article)
    {
        Gate::authorize('view', $article);

        $article = Cache::rememberForever(
            self::showCacheKey($article->id),
            fn () => $article->load(['comments' => fn ($query) => $query->where('is_approved', true)->with('user')]),
        );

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

        Cache::flush();

        return redirect()
            ->route('articles.index');
    }

    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        Cache::flush();

        return redirect()
            ->route('articles.index');
    }
}
