<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Один просмотр страницы статьи (пишет посредник LogArticleView)
class ArticleView extends Model
{
    protected $fillable = [
        'url',
        'article_id',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
