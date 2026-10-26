<?php

namespace App\Console\Commands;

use App\Mail\DailyStatsMail;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

#[Signature('stats:daily')]
#[Description('Отправить модераторам статистику сайта за сегодня: просмотры новостей и новые комментарии')]
class SendDailyStats extends Command
{
    public function handle(): int
    {
        $today = today();

        $viewsCount = ArticleView::where('created_at', '>=', $today)->count();

        // Просмотры по каждой статье, самые просматриваемые сверху
        $articles = ArticleView::where('created_at', '>=', $today)
            ->selectRaw('article_id, count(*) as views_count')
            ->groupBy('article_id')
            ->orderByDesc('views_count')
            ->with('article:id,title')
            ->get();

        $commentsCount = Comment::where('created_at', '>=', $today)->count();

        $moderators = User::whereHas('role', fn ($query) => $query->where('name', Role::MODERATOR))->get();

        if ($moderators->isEmpty()) {
            $this->warn('Модераторов нет, письмо не отправлено.');

            return self::SUCCESS;
        }

        Mail::to($moderators)->send(new DailyStatsMail($today, $viewsCount, $articles, $commentsCount));

        $this->info("Статистика отправлена: просмотров {$viewsCount}, комментариев {$commentsCount}.");

        return self::SUCCESS;
    }
}
