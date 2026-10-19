<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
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
            ->with('success', 'Комментарий добавлен.');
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

        return redirect()
            ->route('articles.show', $comment->article_id)
            ->with('success', 'Комментарий изменён.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete-comment', $comment);

        $comment->delete();

        return redirect()
            ->route('articles.show', $comment->article_id)
            ->with('success', 'Комментарий удалён.');
    }
}
