<?php

namespace App\Http\Middleware;

use App\Models\ArticleView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Сохраняет url каждого успешного просмотра статьи в таблицу article_views
class LogArticleView
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // 404 и 403 просмотром не считаем
        if ($response->isSuccessful()) {
            $article = $request->route('article');

            ArticleView::create([
                'url' => $request->fullUrl(),
                'article_id' => is_object($article) ? $article->id : $article,
            ]);
        }

        return $response;
    }
}
