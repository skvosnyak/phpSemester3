<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Article extends Model
{
    use HasFactory;

    public const PER_PAGE = 6;

    public const INDEX_CACHE_TTL = 600;

    protected $fillable = [
        'title',
        'description',
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(ArticleView::class);
    }

    // Ключи кеша общие для веб-версии и API

    public static function indexCacheKey(int $page): string
    {
        return "articles.index.page.{$page}";
    }

    public static function showCacheKey(int $articleId): string
    {
        return "articles.show.{$articleId}";
    }

    // Новая статья сдвигает все страницы списка — сбрасываем кеш каждой
    public static function forgetIndexCache(): void
    {
        $lastPage = (int) ceil(static::count() / static::PER_PAGE);

        for ($page = 1; $page <= $lastPage; $page++) {
            Cache::forget(static::indexCacheKey($page));
        }
    }
}
