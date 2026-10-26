<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Переход по уведомлению: отмечаем его прочитанным и открываем статью
    public function read(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $article = Article::find($notification->data['article_id'] ?? null);

        if (! $article) {
            return redirect()
                ->route('articles.index');
        }

        return redirect()
            ->route('articles.show', $article);
    }
}
