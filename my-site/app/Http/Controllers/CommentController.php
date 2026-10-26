<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        Gate::authorize('add-comment');

        $validated = $request->validate([
            'text' => 'required|string|max:1000',
        ]);

        $comment = new Comment($validated);
        $comment->user()->associate($request->user());
        $article->comments()->save($comment);

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Комментарий отправлен и ожидает модерации.');
    }

    public function moderation()
    {
        Gate::authorize('moderate-comments');

        $comments = Comment::where('is_approved', false)->with(['user', 'article'])->latest()->get();

        return view('pages.comments.moderation', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        Gate::authorize('moderate-comments');

        $comment->is_approved = true;
        $comment->save();

        // Одобренные комментарии закешированы вместе со страницей статьи
        Cache::forget(ArticleController::showCacheKey($comment->article_id));

        return redirect()
            ->route('comments.moderation')
            ->with('success', 'Комментарий принят.');
    }

    public function reject(Comment $comment)
    {
        Gate::authorize('moderate-comments');

        $comment->delete();

        return redirect()
            ->route('comments.moderation')
            ->with('success', 'Комментарий отклонён.');
    }

    public function edit(Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        return view('pages.comments.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('update-comment', $comment);

        $validated = $request->validate([
            'text' => 'required|string|max:1000',
        ]);

        $comment->update($validated);

        Cache::forget(ArticleController::showCacheKey($comment->article_id));

        return redirect()
            ->route('articles.show', $comment->article_id)
            ->with('success', 'Комментарий изменён.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete-comment', $comment);

        $comment->delete();

        Cache::forget(ArticleController::showCacheKey($comment->article_id));

        return redirect()
            ->route('articles.show', $comment->article_id)
            ->with('success', 'Комментарий удалён.');
    }
}
